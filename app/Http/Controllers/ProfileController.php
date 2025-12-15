<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;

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
    
      public function showForm()
    {
        return view('auth.complete-profile');
    }

//   public function saveForm(Request $request)
// {
//     $request->validate([
//         'state'   => 'required|string',
//         'gender'  => 'required|string',

//         // Phone validation rule
//         'phone' => [
//             'required',
//             'regex:/^\+?[0-9]{10,15}$/'
//         ],
//     ], [
//         'phone.regex' => 'Enter a valid phone number (e.g. +2348012345678 or 08012345678).'
//     ]);

//     $user = Auth::user();
//     $user->update($request->only('state', 'phone', 'gender'));

//     return redirect('/home');
// }

public function saveForm(Request $request)
{
    $request->validate([
        'state'   => 'required|string',
        'gender'  => 'required|string',

        // Phone validation rule (international or local)
        'phone' => [
            'required',
            'regex:/^\+?[0-9]{10,15}$/'
        ],
    ], [
        'phone.regex' => 'Enter a valid phone number (e.g. +2348012345678 or 08012345678).'
    ]);

    $user = Auth::user();
    $user->update($request->only('state', 'phone', 'gender'));
    
    // Send the queued welcome email
        Mail::to($user->email)->queue(new WelcomeMail($user));

    // ---------------------------------
    // 🔥 PROFILE COMPLETION EVENT
    // ---------------------------------
    $eventId      = (string) \Illuminate\Support\Str::uuid();
    $eventValue   = 1.0;
    $currencyCode = 'NGN';

    return redirect('/home')->with([
        'success' => 'Profile updated successfully!',
        'registration_success' => [
            'event_id' => $eventId,
            'value'    => $eventValue,
            'currency' => $currencyCode,
            'username' => $user->username,
        ]
    ]);
}


    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('success', 'profile-updated');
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

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
