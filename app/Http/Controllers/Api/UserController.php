<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Claim;
use App\Models\Dispute;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\Payment;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with('hospital:id,user_id,name,status,sha_status')
            ->when($request->role,   fn($q) => $q->where('role',   $request->role))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->search, fn($q) =>
                $q->where(function ($q2) use ($request) {
                    $q2->where('name',  'like', "%{$request->search}%")
                       ->orWhere('email','like', "%{$request->search}%")
                       ->orWhere('phone','like', "%{$request->search}%");
                })
            )
            ->latest()
            ->paginate(20);

        return response()->json($users);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => ['required','in:active,suspended']]);
        $user = User::findOrFail($id);
        abort_if($user->role === 'system_admin', 422, 'Cannot modify system admin.');
        abort_if($user->id === $request->user()->id, 422, 'Cannot change your own status.');
        $user->update(['status' => $request->status]);
        return response()->json(['message' => 'Status updated.', 'user' => $user]);
    }

    public function destroy(Request $request, $id)
    {
        $user = User::findOrFail($id);
        abort_if($user->role === 'system_admin', 422, 'Cannot delete system admin.');
        abort_if($user->id === $request->user()->id, 422, 'Cannot delete your own account.');
        $user->delete();
        return response()->json(['message' => 'User deleted.']);
    }

    public function publicStats()
    {
        return response()->json([
            'hospitals'    => Hospital::where('status', 'active')->count(),
            'sha_active'   => Hospital::where('sha_status', 'active')->count(),
            'doctors'      => Doctor::where('status', 'active')->count(),
            'appointments' => Appointment::count(),
            'counties'     => Hospital::where('status', 'active')->distinct('county')->count('county'),
        ]);
    }

    // ── SYSTEM ADMIN DASHBOARD ────────────────────────────────────
    public function dashboardStats()
    {
        return response()->json([
            // Users
            'total_users'            => User::count(),
            'total_patients'         => User::where('role', 'patient')->count(),
            'total_hospital_admins'  => User::where('role', 'hospital_admin')->count(),
            // Hospitals
            'total_hospitals'        => Hospital::count(),
            'active_hospitals'       => Hospital::where('status', 'active')->count(),
            'pending_hospitals'      => Hospital::where('status', 'pending')->count(),
            'sha_hospitals'          => Hospital::where('sha_status', 'active')->count(),
            'suspended_hospitals'    => Hospital::where('sha_status', 'suspended')->count(),
            // Doctors
            'total_doctors'          => Doctor::count(),
            'active_doctors'         => Doctor::where('status', 'active')->count(),
            // Appointments
            'total_appointments'     => Appointment::count(),
            'today_appointments'     => Appointment::whereDate('appointment_date', today())->count(),
            'pending_appointments'   => Appointment::where('status', 'pending')->count(),
            'completed_appointments' => Appointment::where('status', 'completed')->count(),
            'cancelled_appointments' => Appointment::where('status', 'cancelled')->count(),
            // Claims
            'total_claims'           => Claim::count(),
            'draft_claims'           => Claim::where('status', 'draft')->count(),
            'submitted_claims'       => Claim::where('status', 'submitted')->count(),
            'approved_claims'        => Claim::where('status', 'approved')->count(),
            'paid_claims'            => Claim::where('status', 'paid')->count(),
            'rejected_claims'        => Claim::where('status', 'rejected')->count(),
            // Disputes
            'total_disputes'         => Dispute::count(),
            'open_disputes'          => Dispute::where('status', 'open')->count(),
            'resolved_disputes'      => Dispute::where('status', 'resolved')->count(),
            // Revenue
            'total_revenue'          => (float) Payment::where('status', 'completed')->sum('amount'),
            'monthly_revenue'        => (float) Payment::where('status', 'completed')
                                            ->whereMonth('paid_at', now()->month)
                                            ->whereYear('paid_at', now()->year)
                                            ->sum('amount'),
            'total_transactions'     => Payment::where('status', 'completed')->count(),
            // Reviews
            'total_reviews'          => Review::count(),
            'avg_rating'             => round((float) Review::avg('rating'), 1),
        ]);
    }

    public function adminAnalytics()
    {
        $monthly = collect(range(5, 0))->map(function ($m) {
            $date = now()->subMonths($m);
            return [
                'month'        => $date->format('M Y'),
                'revenue'      => (float) Payment::where('status', 'completed')
                                    ->whereYear('paid_at', $date->year)
                                    ->whereMonth('paid_at', $date->month)
                                    ->sum('amount'),
                'appointments' => Appointment::whereYear('appointment_date', $date->year)
                                    ->whereMonth('appointment_date', $date->month)
                                    ->count(),
                'claims'       => Claim::whereYear('created_at', $date->year)
                                    ->whereMonth('created_at', $date->month)
                                    ->count(),
            ];
        });

        $byCounty = Hospital::selectRaw('county, count(*) as total')
            ->where('status', 'active')
            ->groupBy('county')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $topHospitals = Hospital::withCount('appointments')
            ->orderByDesc('appointments_count')
            ->limit(5)
            ->get(['id','name','county','sha_status','rating','appointments_count']);

        $appointmentsByStatus = Appointment::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->get();

        $claimsByStatus = Claim::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->get();

        $recentPayments = Payment::with('appointment.user:id,name')
            ->where('status', 'completed')
            ->latest('paid_at')
            ->limit(10)
            ->get(['id','appointment_id','amount','mpesa_receipt_number','paid_at']);

        return response()->json([
            'monthly'                => $monthly,
            'by_county'              => $byCounty,
            'top_hospitals'          => $topHospitals,
            'appointments_by_status' => $appointmentsByStatus,
            'claims_by_status'       => $claimsByStatus,
            'recent_payments'        => $recentPayments,
        ]);
    }

    // ── HOSPITAL ADMIN DASHBOARD ──────────────────────────────────
    public function hospitalDashboardStats(Request $request)
    {
        $authUser = $request->user();
        $hospital = Hospital::where('user_id', $authUser->id)->firstOrFail();

        return response()->json([
            'hospital'               => $hospital,
            // Appointments
            'total_appointments'     => Appointment::where('hospital_id', $hospital->id)->count(),
            'today_appointments'     => Appointment::where('hospital_id', $hospital->id)->whereDate('appointment_date', today())->count(),
            'pending_appointments'   => Appointment::where('hospital_id', $hospital->id)->where('status', 'pending')->count(),
            'confirmed_appointments' => Appointment::where('hospital_id', $hospital->id)->where('status', 'confirmed')->count(),
            'completed_appointments' => Appointment::where('hospital_id', $hospital->id)->where('status', 'completed')->count(),
            'cancelled_appointments' => Appointment::where('hospital_id', $hospital->id)->where('status', 'cancelled')->count(),
            // Doctors
            'total_doctors'          => Doctor::where('hospital_id', $hospital->id)->count(),
            'active_doctors'         => Doctor::where('hospital_id', $hospital->id)->where('status', 'active')->count(),
            // Claims
            'total_claims'           => Claim::where('hospital_id', $hospital->id)->count(),
            'draft_claims'           => Claim::where('hospital_id', $hospital->id)->where('status', 'draft')->count(),
            'submitted_claims'       => Claim::where('hospital_id', $hospital->id)->where('status', 'submitted')->count(),
            'approved_claims'        => Claim::where('hospital_id', $hospital->id)->where('status', 'approved')->count(),
            'paid_claims'            => Claim::where('hospital_id', $hospital->id)->where('status', 'paid')->count(),
            'rejected_claims'        => Claim::where('hospital_id', $hospital->id)->where('status', 'rejected')->count(),
            // Disputes
            'open_disputes'          => Dispute::whereHas('claim', fn($q) => $q->where('hospital_id', $hospital->id))->where('status', 'open')->count(),
            'total_disputes'         => Dispute::whereHas('claim', fn($q) => $q->where('hospital_id', $hospital->id))->count(),
            // Revenue
            'total_revenue'          => (float) Payment::whereHas('appointment', fn($q) => $q->where('hospital_id', $hospital->id))->where('status', 'completed')->sum('amount'),
            'monthly_revenue'        => (float) Payment::whereHas('appointment', fn($q) => $q->where('hospital_id', $hospital->id))->where('status', 'completed')->whereMonth('paid_at', now()->month)->whereYear('paid_at', now()->year)->sum('amount'),
            'total_transactions'     => Payment::whereHas('appointment', fn($q) => $q->where('hospital_id', $hospital->id))->where('status', 'completed')->count(),
            // Reviews
            'total_reviews'          => Review::where('hospital_id', $hospital->id)->count(),
            'avg_rating'             => round((float) Review::where('hospital_id', $hospital->id)->avg('rating'), 1),
        ]);
    }

    public function hospitalAnalytics(Request $request)
    {
        $authUser = $request->user();
        $hospital = Hospital::where('user_id', $authUser->id)->firstOrFail();

        $weekly = collect(range(6, 0))->map(function ($d) use ($hospital) {
            $date = now()->subDays($d);
            return [
                'day'       => $date->format('D d/m'),
                'total'     => Appointment::where('hospital_id', $hospital->id)->whereDate('appointment_date', $date)->count(),
                'completed' => Appointment::where('hospital_id', $hospital->id)->whereDate('appointment_date', $date)->where('status', 'completed')->count(),
            ];
        });

        $claimStatuses = Claim::where('hospital_id', $hospital->id)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->get();

        $topDoctors = Doctor::where('hospital_id', $hospital->id)
            ->withCount('appointments')
            ->orderByDesc('appointments_count')
            ->limit(5)
            ->get(['id','name','specialty','appointments_count']);

        return response()->json([
            'weekly_appointments' => $weekly,
            'claim_statuses'      => $claimStatuses,
            'top_doctors'         => $topDoctors,
        ]);
    }

    // ── PATIENT DASHBOARD ─────────────────────────────────────────
    public function patientDashboardStats(Request $request)
    {
        $authUser = $request->user();

        return response()->json([
            'total_appointments'     => Appointment::where('user_id', $authUser->id)->count(),
            'upcoming_appointments'  => Appointment::where('user_id', $authUser->id)->where('appointment_date', '>=', today())->whereNotIn('status', ['cancelled','no_show'])->count(),
            'completed_appointments' => Appointment::where('user_id', $authUser->id)->where('status', 'completed')->count(),
            'cancelled_appointments' => Appointment::where('user_id', $authUser->id)->where('status', 'cancelled')->count(),
            'pending_appointments'   => Appointment::where('user_id', $authUser->id)->where('status', 'pending')->count(),
            'total_claims'           => Claim::whereHas('appointment', fn($q) => $q->where('user_id', $authUser->id))->count(),
            'total_spent'            => (float) Payment::where('user_id', $authUser->id)->where('status', 'completed')->sum('amount'),
            'total_payments'         => Payment::where('user_id', $authUser->id)->where('status', 'completed')->count(),
            'pending_payments'       => Appointment::where('user_id', $authUser->id)->where('payment_status', 'unpaid')->whereNotIn('status', ['cancelled','no_show'])->count(),
            'sha_status'             => $authUser->sha_status,
            'total_reviews'          => Review::where('user_id', $authUser->id)->count(),
        ]);
    }
}