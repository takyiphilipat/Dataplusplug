<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */


public function update(ProfileUpdateRequest $request): RedirectResponse
{
    $user = $request->user();
    $validated = $request->validated();

    // 1. Handle File Upload
    if ($request->hasFile('avatar')) {
        $file = $request->file('avatar');

        // Generate a unique filename
        $filename = Str::random(20) . '.' . $file->getClientOriginalExtension();
        $destinationPath = public_path('images/avatars');

        // Create directory if it doesn't exist
        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true);
        }

        // 2. Delete the OLD avatar file if it exists
        if ($user->avatar) {
            $oldFilePath = $destinationPath . '/' . $user->avatar;
            if (File::exists($oldFilePath)) {
                File::delete($oldFilePath);
            }
        }

        // 3. Move the new file and update the model attribute
        $file->move($destinationPath, $filename);
        $user->avatar = $filename;
    }

    // 4. Update other fields (excluding avatar which we handled manually)
    unset($validated['avatar']);
    $user->fill($validated);

    // 5. Save everything
    $user->save();

    // 6. Sync referral code (Agent logic)
    if ($user->agent) {
        $user->agent->update([
            'referral_code' => $user->name,
        ]);
    }

    return Redirect::route('profile.edit')->with('status', 'profile-updated');
}


    /**
     * Delete the user's account.
     */

public function destroy(Request $request): RedirectResponse
{
    $request->validateWithBag('userDeletion', [
        'password' => ['required', 'current_password'],
    ]);

    $user = $request->user();

    // Delete avatar file if exists
    if ($user->avatar) {
        $old = public_path('images/avatars/' . $user->avatar);
        if (File::exists($old)) {
            File::delete($old);
        }
    }

    Auth::logout();
    $user->delete();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return Redirect::to('/');
}


}
