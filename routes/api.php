<?php

use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClaimController;
use App\Http\Controllers\Api\DisputeController;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\HospitalController;
use App\Http\Controllers\Api\MpesaController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\ReviewController;
use Illuminate\Support\Facades\Route;

// ── Public ──────────────────────────────────────────────────
Route::post('/register',        [AuthController::class, 'register']);
Route::post('/login',           [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password',  [AuthController::class, 'resetPassword']);



Route::post('/mpesa/callback',  [MpesaController::class, 'callback']);

Route::get('/hospitals',              [HospitalController::class, 'index']);
Route::get('/hospitals/{id}',         [HospitalController::class, 'show']);
Route::get('/hospitals/{id}/doctors', [DoctorController::class,   'index']);
Route::get('/hospitals/{id}/reviews', [ReviewController::class,   'hospitalReviews']);
Route::get('/doctors/{id}',           [DoctorController::class,   'show']);
Route::get('/doctors/{id}/slots',     [DoctorController::class,   'slots']);
Route::get('/stats/public',           [UserController::class,     'publicStats']);

// ── Authenticated ────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout',  [AuthController::class, 'logout']);
    Route::get('/me',       [AuthController::class, 'me']);
    Route::post('/profile', [AuthController::class, 'updateProfile']);

    // FIX: read-all BEFORE {id}/read — wildcard captures "read-all" otherwise
    Route::put('/notifications/read-all',  [NotificationController::class, 'markAllRead']);
    Route::get('/notifications',           [NotificationController::class, 'index']);
    Route::put('/notifications/{id}/read', [NotificationController::class, 'markRead']);

    // ── PATIENT ──────────────────────────────────────────────
    Route::middleware('role:patient')->group(function () {
        Route::post('/appointments',             [AppointmentController::class, 'store']);
        Route::get('/my-appointments',           [AppointmentController::class, 'myAppointments']);
        Route::post('/appointments/{id}/cancel', [AppointmentController::class, 'cancel']);
        Route::post('/mpesa/stk-push',           [MpesaController::class, 'stkPush']);
        Route::post('/mpesa/query-status',       [MpesaController::class, 'queryStatus']);
        Route::post('/mpesa/dev-complete',       [MpesaController::class, 'devComplete']); // dev only
        Route::get('/mpesa/status/{appointmentId}', [MpesaController::class, 'checkStatus']);
        Route::get('/dashboard/patient',         [UserController::class, 'patientDashboardStats']);
        Route::post('/reviews',                  [ReviewController::class, 'store']);
        Route::get('/my-reviews',                [ReviewController::class, 'myReviews']);
    });

    // Shared: patient & hospital_admin can view individual appointment
    Route::get('/appointments/{id}', [AppointmentController::class, 'show']);

    

    // ── HOSPITAL ADMIN ───────────────────────────────────────
    Route::middleware('role:hospital_admin')->group(function () {
        Route::put('/hospitals/{id}',              [HospitalController::class, 'update']);
        Route::post('/doctors',                    [DoctorController::class, 'store']);
        Route::put('/doctors/{id}',                [DoctorController::class, 'update']);
        Route::delete('/doctors/{id}',             [DoctorController::class, 'destroy']);
        Route::get('/hospital/appointments',       [AppointmentController::class, 'hospitalAppointments']);
        Route::post('/appointments/{id}/confirm',  [AppointmentController::class, 'confirm']);
        Route::post('/appointments/{id}/checkin',  [AppointmentController::class, 'checkIn']);
        Route::post('/appointments/{id}/complete', [AppointmentController::class, 'complete']);
        Route::post('/appointments/{id}/cancel',   [AppointmentController::class, 'cancel']);
        Route::get('/claims',                      [ClaimController::class, 'index']);
        Route::post('/claims',                     [ClaimController::class, 'store']);
        Route::get('/claims/{id}',                 [ClaimController::class, 'show']);
        Route::put('/claims/{id}',                 [ClaimController::class, 'update']);
        Route::post('/claims/{id}/submit',         [ClaimController::class, 'submit']);
        Route::post('/claims/{claimId}/disputes',  [DisputeController::class, 'store']);
        Route::get('/my-disputes',                 [DisputeController::class, 'myDisputes']);
        Route::get('/dashboard/hospital',          [UserController::class, 'hospitalDashboardStats']);
        Route::get('/hospital/analytics',          [UserController::class, 'hospitalAnalytics']);
    });

    // ── SYSTEM ADMIN ─────────────────────────────────────────
    Route::middleware('role:system_admin')->group(function () {
        Route::get('/admin/hospitals',             [HospitalController::class, 'adminIndex']);
        Route::post('/admin/hospitals',            [HospitalController::class, 'store']);
        Route::put('/admin/hospitals/{id}',        [HospitalController::class, 'update']);
        Route::delete('/admin/hospitals/{id}',     [HospitalController::class, 'destroy']);
        Route::put('/admin/hospitals/{id}/sha',    [HospitalController::class, 'updateShaStatus']);
        Route::get('/admin/doctors',               [DoctorController::class, 'adminIndex']);
        Route::post('/admin/doctors',              [DoctorController::class, 'store']);
        Route::put('/admin/doctors/{id}',          [DoctorController::class, 'update']);
        Route::delete('/admin/doctors/{id}',       [DoctorController::class, 'destroy']);
        Route::get('/admin/users',                 [UserController::class, 'index']);
        Route::put('/admin/users/{id}/status',     [UserController::class, 'updateStatus']);
        Route::delete('/admin/users/{id}',         [UserController::class, 'destroy']);
        Route::get('/admin/appointments',          [AppointmentController::class, 'adminIndex']);
        Route::get('/admin/claims',                [ClaimController::class, 'adminIndex']);
        Route::put('/admin/claims/{id}/status',    [ClaimController::class, 'updateStatus']);
        Route::get('/admin/disputes',              [DisputeController::class, 'adminIndex']);
        Route::put('/admin/disputes/{id}/resolve', [DisputeController::class, 'resolve']);
        Route::get('/dashboard/admin',             [UserController::class, 'dashboardStats']);
        Route::get('/admin/analytics',             [UserController::class, 'adminAnalytics']);
        Route::get('/admin/reviews',               [ReviewController::class, 'adminIndex']);
    });
});