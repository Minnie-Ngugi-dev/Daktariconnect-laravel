<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Hospital;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HospitalController extends Controller
{
    public function index(Request $request)
    {
        $hospitals = Hospital::with(['doctors' => function ($q) {
                $q->where('status', 'active')
                  ->select('id', 'hospital_id', 'name', 'specialty', 'consultation_fee', 'status');
            }])
            ->where('status', 'active')

            // FIX: Search across name, county, address, specialty AND doctor specialties
            ->when($request->search, function ($q) use ($request) {
                $term = $request->search;
                $q->where(function ($q2) use ($term) {
                    $q2->where('name',      'like', "%{$term}%")
                       ->orWhere('county',   'like', "%{$term}%")
                       ->orWhere('address',  'like', "%{$term}%")
                       ->orWhere('specialty','like', "%{$term}%")
                       ->orWhere('description','like', "%{$term}%");
                });
            })

            ->when($request->county, fn($q) =>
                $q->where('county', 'like', '%' . $request->county . '%')
            )

            // FIX: Specialty search was too exact.
            // Now searches hospital.specialty field AND searches doctors with that specialty
            ->when($request->specialty, function ($q) use ($request) {
                $specialty = $request->specialty;
                $q->where(function ($q2) use ($specialty) {
                    $q2->where('specialty', 'like', "%{$specialty}%")
                       // Also find hospitals that HAVE a doctor with this specialty
                       ->orWhereHas('doctors', function ($dq) use ($specialty) {
                           $dq->where('specialty', 'like', "%{$specialty}%")
                              ->where('status', 'active');
                       });
                });
            })

            ->when($request->sha_only == '1', fn($q) => $q->where('sha_status', 'active'))
            ->when($request->type,  fn($q) => $q->where('type',  $request->type))
            ->when($request->level, fn($q) => $q->where('level', $request->level))
            ->orderByDesc('rating')
            ->paginate(12);

        return response()->json($hospitals);
    }

    public function adminIndex(Request $request)
    {
        $hospitals = Hospital::with('user:id,name,email')
            ->when($request->search, fn($q) =>
                $q->where(function ($q2) use ($request) {
                    $q2->where('name',      'like', "%{$request->search}%")
                       ->orWhere('county',   'like', "%{$request->search}%")
                       ->orWhere('sha_code', 'like', "%{$request->search}%");
                })
            )
            ->when($request->sha_status, fn($q) => $q->where('sha_status', $request->sha_status))
            ->when($request->status,     fn($q) => $q->where('status',     $request->status))
            ->when($request->county,     fn($q) => $q->where('county', 'like', "%{$request->county}%"))
            ->latest()
            ->paginate(15);

        return response()->json($hospitals);
    }

    public function show($id)
    {
        $hospital = Hospital::with([
            'doctors' => fn($q) => $q->where('status', 'active')
                ->select('id', 'hospital_id', 'name', 'specialty',
                         'qualification', 'bio', 'consultation_fee',
                         'schedule_days', 'schedule_start', 'schedule_end',
                         'slot_duration_minutes', 'status'),
            'reviews' => fn($q) => $q->with('user:id,name,avatar')->latest()->limit(10),
        ])->findOrFail($id);

        return response()->json($hospital);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'address'    => ['required', 'string'],
            'county'     => ['required', 'string'],
            'user_id'    => ['required', 'exists:users,id'],
            'sha_status' => ['required', 'in:active,suspended,revoked,pending'],
            'level'      => ['required', 'in:1,2,3,4,5,6'],
            'type'       => ['required', 'in:public,private,mission,ngo'],
        ]);

        $hospital = Hospital::create([
            ...$request->only([
                'user_id', 'name', 'description', 'email', 'phone',
                'address', 'county', 'sub_county', 'specialty',
                'sha_status', 'sha_code', 'level', 'type',
                'logo', 'cover_image',
            ]),
            'slug'   => Str::slug($request->name) . '-' . Str::random(5),
            'status' => 'active',
        ]);

        return response()->json([
            'message'  => 'Hospital created.',
            'hospital' => $hospital,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $hospital = Hospital::findOrFail($id);

        /** @var \App\Models\User $user */
        $user = $request->user();

        if ($user->isHospitalAdmin()) {
            abort_if($hospital->user_id !== $user->id, 403, 'Unauthorized.');
        }

        $hospital->update($request->only([
            'name', 'description', 'email', 'phone',
            'address', 'county', 'sub_county', 'specialty',
            'services', 'logo', 'cover_image',
        ]));

        return response()->json(['message' => 'Hospital updated.', 'hospital' => $hospital->fresh()]);
    }

    public function updateShaStatus(Request $request, $id)
    {
        $request->validate([
            'sha_status' => ['required', 'in:active,suspended,revoked,pending'],
            'sha_code'   => ['nullable', 'string'],
        ]);

        $hospital = Hospital::findOrFail($id);

        $hospital->update([
            'sha_status'  => $request->sha_status,
            'sha_code'    => $request->sha_code ?? $hospital->sha_code,
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
            'status'      => $request->sha_status === 'active' ? 'active' : $hospital->status,
        ]);

        return response()->json(['message' => 'SHA status updated.', 'hospital' => $hospital->fresh()]);
    }

    public function destroy($id)
    {
        Hospital::findOrFail($id)->delete();
        return response()->json(['message' => 'Hospital deleted.']);
    }
}