<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Claim;
use App\Models\Hospital;
use App\Models\Notification;
use App\Mail\ClaimStatusMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ClaimController extends Controller
{
    public function index(Request $request)
    {
        $hospital = Hospital::where('user_id', $request->user()->id)->firstOrFail();

        $claims = Claim::with([
                'appointment.user:id,name,phone',
                'appointment.doctor:id,name,specialty',
            ])
            ->where('hospital_id', $hospital->id)
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15);

        return response()->json($claims);
    }

    public function adminIndex(Request $request)
    {
        $claims = Claim::with([
                'hospital:id,name,county',
                'appointment.user:id,name',
                'submittedBy:id,name',
            ])
            ->when($request->status,      fn($q) => $q->where('status', $request->status))
            ->when($request->hospital_id, fn($q) => $q->where('hospital_id', $request->hospital_id))
            ->when($request->search,      fn($q) =>
                $q->where('claim_ref', 'like', "%{$request->search}%")
                  ->orWhere('icd10_code', 'like', "%{$request->search}%")
            )
            ->latest()
            ->paginate(20);

        return response()->json($claims);
    }

    public function show(Request $request, $id)
    {
        $claim = Claim::with([
            'appointment.user:id,name,phone',
            'appointment.doctor:id,name,specialty',
            'hospital:id,name,county,sha_code',
            'disputes.raisedBy:id,name',
            'submittedBy:id,name',
        ])->findOrFail($id);

        // Hospital admins can only see their own hospital's claims
        if ($request->user()->isHospitalAdmin()) {
            $hospital = Hospital::where('user_id', $request->user()->id)->firstOrFail();
            abort_if($claim->hospital_id !== $hospital->id, 403, 'Unauthorized.');
        }

        return response()->json($claim);
    }

    /**
     * FIX: Added store() — was completely missing, claims were never creatable from API.
     * Hospital admin manually creates a claim for a completed appointment.
     */
    public function store(Request $request)
    {
        $request->validate([
            'appointment_id'    => ['required','exists:appointments,id'],
            'icd10_code'        => ['nullable','string','max:20'],
            'icd10_description' => ['nullable','string','max:255'],
            'treatment_notes'   => ['nullable','string'],
            'amount_claimed'    => ['required','numeric','min:0'],
        ]);

        $hospital    = Hospital::where('user_id', $request->user()->id)->firstOrFail();
        $appointment = Appointment::findOrFail($request->appointment_id);

        abort_if($appointment->hospital_id !== $hospital->id, 403, 'Unauthorized.');
        abort_if($appointment->status !== 'completed', 422, 'Claims can only be created for completed appointments.');
        abort_if($appointment->sha_covered === 'no', 422, 'Appointment is not SHA-covered.');

        // Check if claim already exists
        $existing = Claim::where('appointment_id', $appointment->id)->first();
        if ($existing) {
            return response()->json(['message' => 'A claim already exists for this appointment.', 'claim' => $existing], 200);
        }

        $claim = Claim::create([
            'appointment_id'    => $appointment->id,
            'hospital_id'       => $hospital->id,
            'claim_ref'         => 'CLM-' . strtoupper(Str::random(10)),
            'icd10_code'        => $request->icd10_code,
            'icd10_description' => $request->icd10_description,
            'treatment_notes'   => $request->treatment_notes,
            'amount_claimed'    => $request->amount_claimed,
            'status'            => 'draft',
        ]);

        return response()->json(['message' => 'Claim created.', 'claim' => $claim], 201);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'icd10_code'        => ['nullable','string','max:20'],
            'icd10_description' => ['nullable','string','max:255'],
            'treatment_notes'   => ['nullable','string'],
            'amount_claimed'    => ['sometimes','numeric','min:0'],
        ]);

        $hospital = Hospital::where('user_id', $request->user()->id)->firstOrFail();
        $claim    = Claim::where('id', $id)
            ->where('hospital_id', $hospital->id)
            ->where('status', 'draft')   // FIX: was whereIn(['draft']) — same but clearer
            ->firstOrFail();

        $claim->update($request->only([
            'icd10_code','icd10_description','treatment_notes','amount_claimed',
        ]));

        return response()->json(['message' => 'Claim updated.', 'claim' => $claim]);
    }

    public function submit(Request $request, $id)
    {
        $hospital = Hospital::where('user_id', $request->user()->id)->firstOrFail();
        $claim    = Claim::where('id', $id)
            ->where('hospital_id', $hospital->id)
            ->where('status', 'draft')
            ->firstOrFail();

        // FIX: validate claim has required fields before submission
        if (empty($claim->icd10_code)) {
            return response()->json(['message' => 'ICD-10 code is required before submitting.'], 422);
        }

        $claim->update([
            'status'        => 'submitted',
            'submitted_at'  => now(),
            'submitted_by'  => $request->user()->id,
            'sha_reference' => 'SHA-REF-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
        ]);

        return response()->json(['message' => 'Claim submitted to SHA successfully.', 'claim' => $claim]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status'           => ['required','in:under_review,approved,paid,rejected'],
            'amount_approved'  => ['nullable','numeric','min:0'],
            'amount_paid'      => ['nullable','numeric','min:0'],
            'rejection_reason' => ['required_if:status,rejected','nullable','string'],
            'sha_reference'    => ['nullable','string'],
        ]);

        $claim   = Claim::with('hospital')->findOrFail($id);
        $updates = ['status' => $request->status];

        if ($request->status === 'approved') {
            $updates['amount_approved'] = $request->amount_approved ?? $claim->amount_claimed;
            $updates['approved_at']     = now();
            if ($request->sha_reference) {
                $updates['sha_reference'] = $request->sha_reference;
            }
        }

        if ($request->status === 'paid') {
            $updates['amount_paid'] = $request->amount_paid ?? $claim->amount_approved ?? $claim->amount_claimed;
            $updates['paid_at']     = now();
        }

        if ($request->status === 'rejected') {
            $updates['rejected_at']      = now();
            $updates['rejection_reason'] = $request->rejection_reason;
        }

        $claim->update($updates);

        // Notify hospital admin
        if ($claim->hospital) {
            Notification::create([
                'user_id' => $claim->hospital->user_id,
                'title'   => 'Claim Status Updated',
                'message' => "Claim {$claim->claim_ref} status changed to " . ucfirst(str_replace('_', ' ', $request->status)) . ".",
                'type'    => in_array($request->status, ['approved','paid']) ? 'success' : 'warning',
            ]);

            try {
                $admin = $claim->hospital->user;
                if ($admin) {
                    Mail::to($admin->email)->send(new ClaimStatusMail($claim, $request->status));
                }
            } catch (\Exception $e) {}
        }

        return response()->json(['message' => 'Claim status updated.', 'claim' => $claim->fresh()]);
    }
}