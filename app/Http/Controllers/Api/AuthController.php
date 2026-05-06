<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeMail;
use App\Models\Hospital;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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
            'name'          => ['required','string','max:255'],
            'email'         => ['required','email','unique:users'],
            'password'      => ['required','confirmed', Rules\Password::min(8)],
            'role'          => ['required','in:patient,hospital_admin'],
            'phone'         => ['nullable','string','max:20'],
            'hospital_name' => ['required_if:role,hospital_admin','nullable','string'],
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

        try {
            Mail::to($user->email)->send(new WelcomeMail($user));
        } catch (\Exception $e) {
            // Silently fail — don't block registration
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
            'email'    => ['required','email'],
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

        // Revoke all old tokens and issue a fresh one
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
            'name'  => ['sometimes','string','max:255'],
            'phone' => ['sometimes','nullable','string','max:20'],
        ]);

        // Handle avatar upload separately before any update() call
        // to avoid the isDirty() false-negative bug
        if ($request->hasFile('avatar')) {
            // Delete old avatar from storage if it exists
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        // Only assign fields explicitly sent in the request
        if ($request->has('name'))  $user->name  = $request->name;
        if ($request->has('phone')) $user->phone = $request->phone;

        $user->save();

        return response()->json([
            'message' => 'Profile updated.',
            'user'    => $user->fresh(), // reload from DB to get avatar_url appended attribute
        ]);
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => ['required','email']]);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? response()->json(['message' => 'Password reset link sent to your email.'])
            : response()->json(['message' => 'Unable to send reset link. Check the email address.'], 400);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => ['required'],
            'email'    => ['required','email'],
            'password' => ['required','confirmed', Rules\Password::min(8)],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill(['password' => Hash::make($password)])->save();
                // Revoke all tokens so no old session remains valid after reset
                $user->tokens()->delete();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? response()->json(['message' => 'Password reset successfully. Please log in.'])
            : response()->json(['message' => 'Invalid or expired reset token.'], 400);
    }
}
