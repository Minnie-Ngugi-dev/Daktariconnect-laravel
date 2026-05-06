<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Claim;
use App\Models\Dispute;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DisputeController extends Controller
{
    public function myDisputes(Request $request)
    {
        $hospital = \App\Models\Hospital::where('user_id', $request->user()->id)->firstOrFail();

        $disputes = Dispute::with(['claim:id,claim_ref,amount_claimed,status'])
            ->whereHas('claim', fn($q) => $q->where('hospital_id', $hospital->id))
            ->latest()
            ->paginate(15);

        return response()->json($disputes);
    }

    public function adminIndex(Request $request)
    {
        $disputes = Dispute::with([
                'claim:id,claim_ref,hospital_id,amount_claimed',
                'claim.hospital:id,name',
                'raisedBy:id,name',
                'resolvedBy:id,name',
            ])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(20);

        return response()->json($disputes);
    }

    public function store(Request $request, $claimId)
    {
        $request->validate([
            'issue_description' => ['required', 'string', 'min:20'],
        ]);

        $claim = Claim::findOrFail($claimId);

        $dispute = Dispute::create([
            'claim_id'          => $claimId,
            'raised_by'         => $request->user()->id,
            'dispute_ref'       => 'DSP-' . strtoupper(Str::random(8)),
            'issue_description' => $request->issue_description,
            'status'            => 'open',
        ]);

        // Update claim status to disputed
        $claim->update(['status' => 'disputed']);

        // Notify system admin
        $admin = \App\Models\User::where('role', 'system_admin')->first();
        if ($admin) {
            Notification::create([
                'user_id' => $admin->id,
                'title'   => 'New Dispute Filed',
                'message' => "Dispute {$dispute->dispute_ref} filed for claim {$claim->claim_ref}.",
                'type'    => 'warning',
            ]);
        }

        return response()->json(['message' => 'Dispute filed.', 'dispute' => $dispute], 201);
    }

    public function resolve(Request $request, $id)
    {
        $request->validate([
            'resolution_notes' => ['required', 'string'],
            'status'           => ['required', 'in:resolved,closed'],
        ]);

        $dispute = Dispute::findOrFail($id);
        $dispute->update([
            'status'           => $request->status,
            'resolution_notes' => $request->resolution_notes,
            'resolved_by'      => $request->user()->id,
            'resolved_at'      => now(),
        ]);

        // Notify hospital admin
        $hospital = $dispute->claim?->hospital;
        if ($hospital) {
            Notification::create([
                'user_id' => $hospital->user_id,
                'title'   => 'Dispute ' . ucfirst($request->status),
                'message' => "Dispute {$dispute->dispute_ref} has been {$request->status}. {$request->resolution_notes}",
                'type'    => 'success',
            ]);
        }

        return response()->json(['message' => "Dispute {$request->status}.", 'dispute' => $dispute]);
    }
}