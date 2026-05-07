<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeMail;
use App\Models\Hospital;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'unique:users'],
            'password'      => ['required', 'confirmed', Rules\Password::min(8)],
            'role'          => ['required', 'in:patient,hospital_admin'],
            'phone'         => ['nullable', 'string', 'max:20'],
            'hospital_name' => ['required_if:role,hospital_admin', 'nullable', 'string'],
        ]);

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'phone'    => $request->phone,
            'avatar'   => $avatarPath,
            'status'   => 'active',
        ]);

        if ($user->role === 'hospital_admin') {
            Hospital::create([
                'user_id'    => $user->id,
                'name'       => $request->hospital_name ?? $user->name . "'s Hospital",
                'address'    => 'Pending',
                'county'     => 'Nairobi',
                'slug'       => Str::slug($request->hospital_name ?? $user->name) . '-' . rand(1000, 9999),
                'status'     => 'pending',
                'sha_status' => 'pending',
            ]);
        }

        // FIX: Wrap in try/catch and log — never crash registration due to email
        try {
            Mail::to($user->email)->send(new WelcomeMail($user));
        } catch (\Exception $e) {
            Log::error('Welcome email failed for ' . $user->email . ': ' . $e->getMessage());
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Registration successful!',
            'user'    => $user->load('hospital'),
            'token'   => $token,
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['message' => 'Invalid email or password.'], 401);
        }

        /** @var User $user */
        $user = User::where('email', $request->email)->with('hospital')->first();

        if ($user->status === 'suspended') {
            Auth::logout();
            return response()->json(['message' => 'Account suspended. Contact support.'], 403);
        }

        $user->tokens()->delete();
        $token = $user->createToken('auth_token')->plainTextToken;
        $user->update(['last_login_at' => now()]);

        return response()->json([
            'message' => 'Login successful.',
            'user'    => $user,
            'token'   => $token,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out successfully.']);
    }

    public function me(Request $request)
    {
        return response()->json($request->user()->load('hospital'));
    }

    public function updateProfile(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        $request->validate([
            'name'        => ['sometimes', 'string', 'max:255'],
            'phone'       => ['sometimes', 'nullable', 'string', 'max:20'],
            'national_id' => ['sometimes', 'nullable', 'string', 'max:20'],
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        if ($request->has('name'))        $user->name        = $request->name;
        if ($request->has('phone'))       $user->phone       = $request->phone;
        if ($request->has('national_id')) $user->national_id = $request->national_id;

        $user->save();

        return response()->json([
            'message' => 'Profile updated.',
            'user'    => $user->fresh(),
        ]);
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);

        // FIX: Wrap in try/catch — if mail fails it was throwing 500
        try {
            $status = Password::sendResetLink($request->only('email'));

            // FIX: Always return 200 even if email not found — security best practice
            // (don't reveal whether an email exists in the database)
            if ($status === Password::RESET_LINK_SENT) {
                return response()->json([
                    'message' => 'If that email is registered, a reset link has been sent.',
                ]);
            }

            if ($status === Password::RESET_THROTTLED) {
                return response()->json([
                    'message' => 'Too many requests. Please wait before trying again.',
                ], 429);
            }

            // Email not found — return 200 anyway for security
            return response()->json([
                'message' => 'If that email is registered, a reset link has been sent.',
            ]);

        } catch (\Exception $e) {
            Log::error('Forgot password error: ' . $e->getMessage());

            // FIX: When MAIL_MAILER=log the link IS generated and stored,
            // check storage/logs/laravel.log for the reset link
            return response()->json([
                'message' => 'If that email is registered, a reset link has been sent. '
                    . (config('app.debug')
                        ? '(Dev: check storage/logs/laravel.log for the link)'
                        : ''),
            ]);
        }
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => ['required'],
            'email'    => ['required', 'email'],
            'password' => ['required', 'confirmed', Rules\Password::min(8)],
        ]);

        try {
            $status = Password::reset(
                $request->only('email', 'password', 'password_confirmation', 'token'),
                function (User $user, string $password) {
                    $user->forceFill(['password' => Hash::make($password)])->save();
                    $user->tokens()->delete();
                }
            );

            if ($status === Password::PASSWORD_RESET) {
                return response()->json(['message' => 'Password reset successfully. Please log in.']);
            }

            if ($status === Password::INVALID_TOKEN) {
                return response()->json(['message' => 'Invalid or expired reset link. Please request a new one.'], 400);
            }

            if ($status === Password::INVALID_USER) {
                return response()->json(['message' => 'No account found with this email address.'], 400);
            }

            return response()->json(['message' => 'Password reset failed. Please try again.'], 400);

        } catch (\Exception $e) {
            Log::error('Reset password error: ' . $e->getMessage());
            return response()->json(['message' => 'Reset failed. Please try again.'], 500);
        }
    }
}