<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class OtpPasswordResetController extends Controller
{
    // Step 1: Show forgot password form
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    // Step 2: Send OTP
    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);

        // ✅ Practice 4 — Rate limit OTP sending (max 3 per minute)
        $key = 'otp-send:' . $request->email;

        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
                'email' => "Too many requests. Please try again in {$seconds} seconds."
            ]);
        }

        RateLimiter::hit($key, 60);

        $otp  = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $user = User::where('email', $request->email)->first();

        // ✅ Practice 1 — Hash OTP before storing
        $user->update([
            'otp'            => Hash::make($otp),
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        // ✅ Practice 5 — Queue the mail instead of sending synchronously
        Mail::to($user->email)->queue(new OtpMail($otp));

        session(['otp_email' => $request->email]);

        return redirect()->route('password.otp.verify.form')
            ->with('status', 'OTP sent to your email.');
    }

    // Step 3: Show OTP verification form
    public function showVerifyForm()
    {
        if (!session('otp_email')) {
            return redirect()->route('password.request');
        }
        return view('auth.verify-otp');
    }

    // Step 4: Verify OTP
    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|digits:6']);

        $email = session('otp_email');

        // ✅ Practice 2 — Rate limit verify attempts (max 5, locked 5 mins)
        $key = 'otp-verify:' . $email;

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
                'otp' => "Too many attempts. Please try again in {$seconds} seconds."
            ]);
        }

        $user = User::where('email', $email)->first();

        // ✅ Practice 1 — Check against hashed OTP
        if (!$user || !Hash::check($request->otp, $user->otp)) {
            RateLimiter::hit($key, 300); // 5 minute lockout
            $remaining = 5 - RateLimiter::attempts($key);
            return back()->withErrors([
                'otp' => "Invalid OTP. {$remaining} attempts remaining."
            ]);
        }

        if (now()->isAfter($user->otp_expires_at)) {
            return back()->withErrors(['otp' => 'OTP has expired. Please request a new one.']);
        }

        RateLimiter::clear($key); // clear attempts on success

        session(['otp_verified' => true]);

        return redirect()->route('password.otp.reset.form');
    }

    // Step 5: Show reset password form
    public function showResetForm()
    {
        if (!session('otp_email') || !session('otp_verified')) {
            return redirect()->route('password.request');
        }
        return view('auth.reset-password-otp');
    }

    // Step 6: Reset password
    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|confirmed',
            \Illuminate\Validation\Rules\Password::min(8)
            ->mixedCase()   // uppercase + lowercase
            ->numbers()     // at least one number
            ->symbols()     // at least one special character
            ->uncompromised(), 
        ]);

        if (!session('otp_email') || !session('otp_verified')) {
            return redirect()->route('password.request');
        }

        $user = User::where('email', session('otp_email'))->first();

        // ✅ Practice 4 — Invalidate OTP after use
        $user->update([
            'password'       => Hash::make($request->password),
            'otp'            => null,
            'otp_expires_at' => null,
        ]);

        session()->forget(['otp_email', 'otp_verified']);

        return redirect()->route('login')
            ->with('status', 'Password reset successfully. Please log in.');
    }
}