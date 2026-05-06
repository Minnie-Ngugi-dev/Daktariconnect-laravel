<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Hospital;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DoctorController extends Controller
{
    public function index($hospitalId)
    {
        $doctors = Doctor::where('hospital_id', $hospitalId)
            ->where('status', 'active')
            ->select('id','hospital_id','name','specialty','qualification','bio',
                     'avatar','schedule_days','schedule_start','schedule_end',
                     'slot_duration_minutes','consultation_fee','status')
            ->get();

        return response()->json($doctors);
    }

    public function adminIndex(Request $request)
    {
        $doctors = Doctor::with('hospital:id,name,county')
            ->when($request->hospital_id, fn($q) => $q->where('hospital_id', $request->hospital_id))
            ->when($request->search, fn($q) =>
                $q->where(function ($sub) use ($request) {
                    $sub->where('name', 'like', "%{$request->search}%")
                        ->orWhere('specialty', 'like', "%{$request->search}%");
                })
            )
            ->latest()
            ->paginate(20);

        return response()->json($doctors);
    }

    public function show($id)
    {
        return response()->json(
            Doctor::with('hospital:id,name,county,address,phone')->findOrFail($id)
        );
    }

    public function slots($id, Request $request)
    {
        $doctor = Doctor::findOrFail($id);
        $date   = $request->date ?? now()->toDateString();

        // Validate date is not in the past
        if ($date < now()->toDateString()) {
            return response()->json(['slots' => [], 'message' => 'Cannot view slots for past dates.'], 422);
        }

        $dayName = Carbon::parse($date)->format('l');
        $days    = $doctor->schedule_days ?? [];

        if (empty($days) || !in_array($dayName, $days)) {
            return response()->json([
                'slots'   => [],
                'message' => "Dr. {$doctor->name} is not available on {$dayName}.",
            ]);
        }

        // FIX: Guard against null schedule_start / schedule_end
        if (!$doctor->schedule_start || !$doctor->schedule_end) {
            return response()->json([
                'slots'   => [],
                'message' => 'Doctor schedule not fully configured.',
            ]);
        }

        $slotDuration = max(1, (int) ($doctor->slot_duration_minutes ?? 30));

        try {
            $start = Carbon::parse($date . ' ' . $doctor->schedule_start);
            $end   = Carbon::parse($date . ' ' . $doctor->schedule_end);
        } catch (\Exception $e) {
            return response()->json(['slots' => [], 'message' => 'Invalid schedule configuration.']);
        }

        if ($start->gte($end)) {
            return response()->json(['slots' => [], 'message' => 'Invalid schedule hours.']);
        }

        // Get booked times
        $booked = \App\Models\Appointment::where('doctor_id', $id)
            ->where('appointment_date', $date)
            ->whereNotIn('status', ['cancelled','no_show'])
            ->pluck('appointment_time')
            ->map(fn($t) => substr((string) $t, 0, 5))
            ->toArray();

        $slots   = [];
        $now     = now();
        $current = $start->copy();

        while ($current->lt($end)) {
            $timeStr    = $current->format('H:i');
            $isPast     = ($date === now()->toDateString()) && $current->lt($now);
            $isBooked   = in_array($timeStr, $booked, true);

            $slots[] = [
                'time'      => $timeStr,
                'label'     => $current->format('g:i A'),
                'available' => !$isBooked && !$isPast,
                'booked'    => $isBooked,
                'past'      => $isPast,
            ];

            $current->addMinutes($slotDuration);
        }

        return response()->json([
            'slots'  => $slots,
            'date'   => $date,
            'day'    => $dayName,
            'doctor' => $doctor->name,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'                  => ['required','string','max:255'],
            'specialty'             => ['required','string','max:255'],
            'email'                 => ['nullable','email'],
            'phone'                 => ['nullable','string','max:20'],
            'consultation_fee'      => ['nullable','numeric','min:0'],
            'slot_duration_minutes' => ['nullable','integer','min:10','max:120'],
            'schedule_days'         => ['nullable','array'],
            'schedule_start'        => ['nullable','date_format:H:i'],
            'schedule_end'          => ['nullable','date_format:H:i'],
        ]);

        if ($request->user()->isHospitalAdmin()) {
            $hospital   = Hospital::where('user_id', $request->user()->id)->firstOrFail();
            $hospitalId = $hospital->id;
        } else {
            $request->validate(['hospital_id' => ['required','exists:hospitals,id']]);
            $hospitalId = $request->hospital_id;
        }

        $doctor = Doctor::create([
            'hospital_id'           => $hospitalId,
            'name'                  => $request->name,
            'email'                 => $request->email,
            'phone'                 => $request->phone,
            'specialty'             => $request->specialty,
            'qualification'         => $request->qualification,
            'bio'                   => $request->bio,
            // FIX: Decode schedule_days if it arrives as a JSON string
            'schedule_days'         => is_string($request->schedule_days)
                                        ? json_decode($request->schedule_days, true)
                                        : ($request->schedule_days ?? []),
            'schedule_start'        => $request->schedule_start ?? '08:00',
            'schedule_end'          => $request->schedule_end   ?? '17:00',
            'slot_duration_minutes' => $request->slot_duration_minutes ?? 30,
            'consultation_fee'      => $request->consultation_fee ?? 0,
            'added_by'              => $request->user()->id,
            'status'                => 'active',
        ]);

        return response()->json([
            'message' => 'Doctor added successfully.',
            'doctor'  => $doctor->load('hospital:id,name'),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'                  => ['sometimes','string','max:255'],
            'specialty'             => ['sometimes','string','max:255'],
            'email'                 => ['nullable','email'],
            'phone'                 => ['nullable','string','max:20'],
            'consultation_fee'      => ['nullable','numeric','min:0'],
            'slot_duration_minutes' => ['nullable','integer','min:10','max:120'],
            'schedule_days'         => ['nullable','array'],
            'schedule_start'        => ['nullable','date_format:H:i'],
            'schedule_end'          => ['nullable','date_format:H:i'],
            'status'                => ['nullable','in:active,inactive,on_leave'],
        ]);

        $doctor = Doctor::findOrFail($id);

        if ($request->user()->isHospitalAdmin()) {
            $hospital = Hospital::where('user_id', $request->user()->id)->firstOrFail();
            abort_if($doctor->hospital_id !== $hospital->id, 403, 'Unauthorized.');
        }

        $data = $request->only([
            'name','email','phone','specialty','qualification',
            'bio','schedule_start','schedule_end',
            'slot_duration_minutes','consultation_fee','status',
        ]);

        // FIX: handle schedule_days cast
        if ($request->has('schedule_days')) {
            $data['schedule_days'] = is_string($request->schedule_days)
                ? json_decode($request->schedule_days, true)
                : $request->schedule_days;
        }

        $doctor->update($data);

        return response()->json(['message' => 'Doctor updated.', 'doctor' => $doctor->fresh()]);
    }

    public function destroy(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);

        if ($request->user()->isHospitalAdmin()) {
            $hospital = Hospital::where('user_id', $request->user()->id)->firstOrFail();
            abort_if($doctor->hospital_id !== $hospital->id, 403, 'Unauthorized.');
        }

        $doctor->delete();

        return response()->json(['message' => 'Doctor removed successfully.']);
    }
}