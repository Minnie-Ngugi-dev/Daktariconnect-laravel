<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Claim;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AppointmentController extends Controller
{
  public function store(Request $request)
{
    $request->validate([
        'hospital_id'      => ['required','exists:hospitals,id'],
        'doctor_id'        => ['required','exists:doctors,id'],
        'appointment_date' => ['required','date','after_or_equal:today'],
        'appointment_time' => ['required','string'],
        'reason'           => ['nullable','string','max:500'],
    ]);

    $doctor   = Doctor::findOrFail($request->doctor_id);
    $hospital = Hospital::findOrFail($request->hospital_id);

    if ($doctor->hospital_id !== $hospital->id) {
        return response()->json(['message' => 'Doctor does not belong to this hospital.'], 422);
    }
    if ($doctor->status !== 'active') {
        return response()->json(['message' => 'Doctor is currently unavailable.'], 422);
    }

    $duplicate = Appointment::where('user_id', $request->user()->id)
        ->where('doctor_id', $request->doctor_id)
        ->where('appointment_date', $request->appointment_date)
        ->where('appointment_time', $request->appointment_time)
        ->whereNotIn('status', ['cancelled','no_show'])
        ->exists();

    if ($duplicate) {
        return response()->json(['message' => 'You already have an appointment at this time.'], 422);
    }

    $queue = Appointment::where('doctor_id', $request->doctor_id)
        ->where('appointment_date', $request->appointment_date)
        ->whereNotIn('status', ['cancelled','no_show'])
        ->count() + 1;

    $appointment = Appointment::create([
        'user_id'          => $request->user()->id,
        'hospital_id'      => $request->hospital_id,
        'doctor_id'        => $request->doctor_id,
        'appointment_date' => $request->appointment_date,
        'appointment_time' => $request->appointment_time,
        'reason'           => $request->reason,
        'amount_due'       => $doctor->consultation_fee,
        'queue_position'   => $queue,
        'sha_covered'      => $request->user()->sha_status === 'active' ? 'yes' : 'no',
        'appointment_ref'  => 'DC-' . strtoupper(\Illuminate\Support\Str::random(8)),
        'status'           => 'pending',
        'payment_status'   => 'unpaid',
    ]);

    // Auto-create SHA claim for SHA-covered
    if ($appointment->sha_covered === 'yes') {
        \App\Models\Claim::create([
            'appointment_id' => $appointment->id,
            'hospital_id'    => $appointment->hospital_id,
            'claim_ref'      => 'CLM-' . strtoupper(\Illuminate\Support\Str::random(10)),
            'amount_claimed' => $doctor->consultation_fee,
            'status'         => 'draft',
        ]);
    }

    // Eager load for notifications
    $appointment->load(['doctor:id,name,specialty', 'hospital:id,name', 'user:id,name,email,phone']);

    // In-app notification
    Notification::create([
        'user_id' => $request->user()->id,
        'title'   => '📅 Appointment Booked',
        'message' => "Your appointment with Dr. {$doctor->name} at {$hospital->name} on {$request->appointment_date} at {$request->appointment_time} has been booked. Ref: {$appointment->appointment_ref}",
        'type'    => 'success',
    ]);

    // Email notification
    try {
        \Illuminate\Support\Facades\Mail::to($request->user()->email)
            ->send(new \App\Mail\AppointmentConfirmedMail($appointment));
    } catch (\Exception $e) {
        \Illuminate\Support\Facades\Log::error('Booking email error: ' . $e->getMessage());
    }

    // SMS notification
    try {
        (new \App\Services\SmsService())->sendAppointmentBooked($appointment);
    } catch (\Exception $e) {
        \Illuminate\Support\Facades\Log::error('Booking SMS error: ' . $e->getMessage());
    }

    return response()->json([
        'message'     => 'Appointment booked successfully!',
        'appointment' => $appointment,
    ], 201);
}

    public function myAppointments(Request $request)
    {
        $appointments = Appointment::with([
                'doctor:id,name,specialty,avatar',
                'hospital:id,name,county,address',
                'payment:id,appointment_id,status,mpesa_receipt_number,amount,paid_at',
            ])
            ->where('user_id', $request->user()->id)
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->orderByDesc('appointment_date')
            ->orderByDesc('appointment_time')
            ->paginate(10);

        return response()->json($appointments);
    }

    public function show(Request $request, $id)
    {
        $appointment = Appointment::with([
            'doctor:id,name,specialty,phone,avatar',
            'hospital:id,name,county,address,phone',
            'user:id,name,phone',
            'payment',
            'claim',
        ])->findOrFail($id);

        // Patients can only see their own; hospital admins only their hospital's
        if ($request->user()->isPatient()) {
            abort_if($appointment->user_id !== $request->user()->id, 403, 'Unauthorized.');
        } elseif ($request->user()->isHospitalAdmin()) {
            $hospital = Hospital::where('user_id', $request->user()->id)->firstOrFail();
            abort_if($appointment->hospital_id !== $hospital->id, 403, 'Unauthorized.');
        }

        return response()->json($appointment);
    }

    public function hospitalAppointments(Request $request)
    {
        $hospital = Hospital::where('user_id', $request->user()->id)->firstOrFail();

        $appointments = Appointment::with([
                'user:id,name,phone,sha_status',
                'doctor:id,name,specialty',
                'payment:id,appointment_id,status,amount',
            ])
            ->where('hospital_id', $hospital->id)
            ->when($request->date, fn($q) => $q->whereDate('appointment_date', $request->date))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->search, fn($q) =>
                $q->whereHas('user', fn($u) =>
                    $u->where('name', 'like', "%{$request->search}%")
                      ->orWhere('phone', 'like', "%{$request->search}%")
                )
            )
            ->orderBy('appointment_date')
            ->orderBy('queue_position')
            ->paginate(15);

        return response()->json($appointments);
    }

    public function adminIndex(Request $request)
    {
        $appointments = Appointment::with([
                'user:id,name,phone',
                'doctor:id,name,specialty',
                'hospital:id,name,county',
            ])
            ->when($request->status,      fn($q) => $q->where('status', $request->status))
            ->when($request->date,        fn($q) => $q->whereDate('appointment_date', $request->date))
            ->when($request->hospital_id, fn($q) => $q->where('hospital_id', $request->hospital_id))
            ->latest('appointment_date')
            ->paginate(20);

        return response()->json($appointments);
    }

    public function confirm(Request $request, $id)
    {
        $hospital    = Hospital::where('user_id', $request->user()->id)->firstOrFail();
        $appointment = Appointment::where('id', $id)
            ->where('hospital_id', $hospital->id)
            ->firstOrFail();

        abort_if(
            !in_array($appointment->status, ['pending']),
            422,
            'Only pending appointments can be confirmed.'
        );

        $appointment->update(['status' => 'confirmed', 'confirmed_at' => now()]);

        Notification::create([
            'user_id' => $appointment->user_id,
            'title'   => 'Appointment Confirmed',
            'message' => "Your appointment on {$appointment->appointment_date->format('D, d M Y')} at {$appointment->appointment_time} has been confirmed. Please arrive 15 minutes early.",
            'type'    => 'success',
        ]);

        return response()->json([
            'message'     => 'Appointment confirmed.',
            'appointment' => $appointment->fresh()->load(['doctor:id,name','hospital:id,name']),
        ]);
    }

    public function checkIn(Request $request, $id)
    {
        $hospital    = Hospital::where('user_id', $request->user()->id)->firstOrFail();
        $appointment = Appointment::where('id', $id)
            ->where('hospital_id', $hospital->id)
            ->firstOrFail();

        abort_if(
            !in_array($appointment->status, ['confirmed','pending']),
            422,
            'Appointment cannot be checked in at this stage.'
        );

        $appointment->update(['status' => 'checked_in']);

        Notification::create([
            'user_id' => $appointment->user_id,
            'title'   => 'Checked In',
            'message' => "You have been checked in at {$hospital->name}. Please wait to be called.",
            'type'    => 'info',
        ]);

        return response()->json(['message' => 'Patient checked in.', 'appointment' => $appointment]);
    }

    public function complete(Request $request, $id)
    {
        $hospital = Hospital::where('user_id', $request->user()->id)->firstOrFail();

        // FIX: Eager-load hospital to avoid N+1 crash in notification below
        $appointment = Appointment::with('hospital:id,name')
            ->where('id', $id)
            ->where('hospital_id', $hospital->id)
            ->firstOrFail();

        abort_if(
            !in_array($appointment->status, ['checked_in','confirmed','in_progress']),
            422,
            'Appointment cannot be completed at this stage.'
        );

        $appointment->update(['status' => 'completed', 'completed_at' => now()]);

        Notification::create([
            'user_id' => $appointment->user_id,
            'title'   => 'Visit Complete',
            // FIX: Use already-loaded hospital->name instead of lazy-loading
            'message' => "Your visit to {$appointment->hospital->name} has been marked complete. Please rate your experience.",
            'type'    => 'info',
        ]);

        return response()->json(['message' => 'Appointment completed.', 'appointment' => $appointment]);
    }

    public function cancel(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);

        if ($request->user()->isPatient()) {
            abort_if($appointment->user_id !== $request->user()->id, 403, 'Unauthorized.');
        } elseif ($request->user()->isHospitalAdmin()) {
            $hospital = Hospital::where('user_id', $request->user()->id)->firstOrFail();
            abort_if($appointment->hospital_id !== $hospital->id, 403, 'Unauthorized.');
        }

        abort_if(
            in_array($appointment->status, ['completed','cancelled']),
            422,
            'Appointment cannot be cancelled.'
        );

        $appointment->update([
            'status'              => 'cancelled',
            'cancelled_at'        => now(),
            'cancelled_by'        => $request->user()->id,
            'cancellation_reason' => $request->reason,
        ]);

        // Notify the patient if cancelled by hospital admin
        if ($request->user()->isHospitalAdmin()) {
            Notification::create([
                'user_id' => $appointment->user_id,
                'title'   => 'Appointment Cancelled',
                'message' => "Your appointment on {$appointment->appointment_date->format('d M Y')} has been cancelled by the hospital" . ($request->reason ? ": {$request->reason}" : '.'),
                'type'    => 'warning',
            ]);
        }

        return response()->json(['message' => 'Appointment cancelled.', 'appointment' => $appointment]);
    }
}