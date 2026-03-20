<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\RegistrationOtpMail;
use App\Models\Agent;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    // Step 1: Show registration form
    public function create(): View
    {
        return view('auth.register');
    }

    // Step 2: Validate form, send OTP, store data in session
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name'  => ['required', 'string', 'max:255'],
            'avatar'     => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:204800'],
            'name'       => ['required', 'string', 'max:255', 'unique:' . User::class, 'regex:/^\S*$/'],
            'email'      => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'mobile'     => ['required', 'string', 'size:10', 'regex:/^0[0-9]{9}$/', 'unique:' . User::class],
            'password'   => ['required', 'confirmed',
                \Illuminate\Validation\Rules\Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
                    ->uncompromised(),
            ],
        ], [
            'first_name.required' => 'First name is required.',
            'last_name.required'  => 'Last name is required.',
            'name.required'       => 'Username is required.',
            'name.unique'         => 'This username is already taken.',
            'name.regex'          => 'Username cannot contain spaces.',
            'email.required'      => 'Email address is required.',
            'email.email'         => 'Please enter a valid email address.',
            'email.unique'        => 'This email is already registered.',
            'mobile.required'     => 'Mobile number is required.',
            'mobile.size'         => 'Mobile number must be exactly 10 digits.',
            'mobile.regex'        => 'Mobile number must start with 0 and contain only digits.',
            'mobile.unique'       => 'This mobile number is already registered.',
            'password.required'   => 'Password is required.',
            'password.confirmed'  => 'Passwords do not match.',
            'avatar.image'        => 'The avatar must be an image file.',
            'avatar.mimes'        => 'The avatar must be a jpeg, png, jpg, gif, or webp.',
            'avatar.max'          => 'The avatar may not be greater than 200 MB.',
        ]);

        // Rate limit OTP sending per email
        $rateLimitKey = 'reg-otp-send:' . $request->email;
        if (RateLimiter::tooManyAttempts($rateLimitKey, 3)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);
            return back()->withErrors([
                'email' => "Too many attempts. Try again in {$seconds} seconds."
            ])->withInput();
        }
        RateLimiter::hit($rateLimitKey, 60);

        // Handle avatar upload temporarily
        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $file      = $request->file('avatar');
            $filename  = Str::random(20) . '.' . $file->getClientOriginalExtension();
            $destination = public_path('images/avatars/tmp');
            if (!File::exists($destination)) {
                File::makeDirectory($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $avatarPath = $filename;
        }

        // Generate and hash OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store all registration data in session
        session([
            'reg_data' => [
                'first_name' => $request->first_name,
                'last_name'  => $request->last_name,
                'name'       => $request->name,
                'email'      => $request->email,
                'mobile'     => $request->mobile,
                'password'   => Hash::make($request->password),
                'avatar'     => $avatarPath,
            ],
            'reg_otp'            => Hash::make($otp),
            'reg_otp_expires_at' => now()->addMinutes(10)->timestamp,
            'reg_email'          => $request->email,
        ]);

        // Send OTP
        Mail::to($request->email)->queue(new RegistrationOtpMail($otp));

        return redirect()->route('register.verify.form')
            ->with('status', 'A verification code has been sent to ' . $request->email);
    }

    // Step 3: Show OTP verification form
    public function showVerifyForm(): View|RedirectResponse
    {
        if (!session('reg_email')) {
            return redirect()->route('register');
        }
        return view('auth.verify-registration-otp');
    }

    // Step 4: Verify OTP and create account
    public function verifyAndRegister(Request $request): RedirectResponse
    {
        $request->validate(['otp' => 'required|digits:6']);

        $email = session('reg_email');

        if (!$email || !session('reg_data')) {
            return redirect()->route('register')
                ->withErrors(['otp' => 'Session expired. Please register again.']);
        }

        // Rate limit OTP verify attempts
        $rateLimitKey = 'reg-otp-verify:' . $email;
        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);
            return back()->withErrors([
                'otp' => "Too many attempts. Try again in {$seconds} seconds."
            ]);
        }

        // Check OTP
        if (!Hash::check($request->otp, session('reg_otp'))) {
            RateLimiter::hit($rateLimitKey, 300);
            $remaining = 5 - RateLimiter::attempts($rateLimitKey);
            return back()->withErrors([
                'otp' => "Invalid OTP. {$remaining} attempt(s) remaining."
            ]);
        }

        // Check expiry
        if (now()->timestamp > session('reg_otp_expires_at')) {
            session()->forget(['reg_data', 'reg_otp', 'reg_otp_expires_at', 'reg_email']);
            return redirect()->route('register')
                ->withErrors(['email' => 'OTP expired. Please register again.']);
        }

        RateLimiter::clear($rateLimitKey);

        // Create account now that email is verified
        $data = session('reg_data');

        DB::beginTransaction();
        try {
            // Move avatar from tmp to final location
            $avatarPath = null;
            if ($data['avatar']) {
                $tmpPath  = public_path('images/avatars/tmp/' . $data['avatar']);
                $finalDir = public_path('images/avatars');
                if (File::exists($tmpPath)) {
                    File::move($tmpPath, $finalDir . '/' . $data['avatar']);
                }
                $avatarPath = $data['avatar'];
            }

            $user = User::create([
                'first_name'        => $data['first_name'],
                'last_name'         => $data['last_name'],
                'name'              => $data['name'],
                'email'             => $data['email'],
                'mobile'            => $data['mobile'],
                'password'          => $data['password'],
                'is_agent'          => true,
                'is_admin'          => false,
                'avatar'            => $avatarPath,
                'email_verified_at' => now(), // mark as verified
            ]);

            $agent = Agent::create([
                'user_id'       => $user->id,
                'is_active'     => true,
                'referral_code' => $user->name,
            ]);

            DB::commit();

            // Clear session
            session()->forget(['reg_data', 'reg_otp', 'reg_otp_expires_at', 'reg_email']);

            event(new Registered($user));
            Auth::login($user);

            return redirect()->route('profile.edit')
                ->with('success', 'Welcome! Your account is verified. Your referral code is: ' . $agent->referral_code);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Registration failed. Please try again.');
        }
    }
}