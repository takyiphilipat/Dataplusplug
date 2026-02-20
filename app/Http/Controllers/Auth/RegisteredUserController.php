<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Agent;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
      $request->validate([
    'first_name' => ['required', 'string', 'max:255'],
    'last_name' => ['required', 'string', 'max:255'],
    'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:204800'],
    'name' => [
    'required',
    'string',
    'max:255',
    'unique:' . User::class,
    'regex:/^\S*$/', // no spaces allowed
],

    'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
    'mobile' => ['required', 'string', 'size:10', 'regex:/^0[0-9]{9}$/', 'unique:' . User::class],
    'password' => ['required', 'confirmed', Rules\Password::defaults()],
], [
    'first_name.required' => 'First name is required.',
    'last_name.required' => 'Last name is required.',
    'name.required' => 'Username is required.',
    'name.unique' => 'This username is already taken.',
    'email.required' => 'Email address is required.',
    'email.email' => 'Please enter a valid email address.',
    'email.unique' => 'This email is already registered.',
    'mobile.required' => 'Mobile number is required.',
    'mobile.size' => 'Mobile number must be exactly 10 digits.',
    'mobile.regex' => 'Mobile number must start with 0 and contain only digits.',
    'name.regex' => 'Username cannot contain spaces.',
    'mobile.unique' => 'This mobile number is already registered.',
    'password.required' => 'Password is required.',
    'password.confirmed' => 'Passwords do not match.',
    'avatar.image' => 'The avatar must be an image file.', 'avatar.mimes' => 'The avatar must be a file of type: jpeg, png, jpg, gif, webp.', 'avatar.max' => 'The avatar may not be greater than 200 MB.',
]);




$avatarPath = null;
if ($request->hasFile('avatar')) {
    $file = $request->file('avatar');
    $filename = Str::random(20) . '.' . $file->getClientOriginalExtension();

    $destination = public_path('images/avatars');
    if (! File::exists($destination)) {
        File::makeDirectory($destination, 0755, true);
    }

    $file->move($destination, $filename);
    $avatarPath = $filename; // store only filename in DB
}


  





        DB::beginTransaction();

        try {
            // Create user as agent
            $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'name' => $request->name,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'password' => Hash::make($request->password),
                'is_agent' => true, // Make them an agent
                'is_admin' => false,
                'avatar' => $avatarPath,
            ]);

            // Create agent profile with auto-generated referral code
            $agent = Agent::create([
                'user_id' => $user->id,
                'is_active' => true,
                'referral_code' => $user->name,
            ]);

            

            DB::commit();

            event(new Registered($user));

            Auth::login($user);

            // Redirect to agent dashboard
            return redirect()->route('filament.agent.pages.dashboard')
                ->with('success', 'Welcome! Your agent account has been created. Your referral code is: ' . $agent->referral_code);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Registration failed. Please try again.')
                ->withInput();
        }
    }
}