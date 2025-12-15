<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\wallet;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Mail\WelcomeMail;

class RegisteredUserController extends Controller
{
    /**
     * Show the registration form.
     * No numeric code is generated anymore—CAPTCHA handles the bot check.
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
            'username' => ['required', 'string', 'max:255', 'unique:' . User::class],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:' . User::class],
            'phone'    => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    // Remove spaces, parentheses, dashes, etc.
                    $formatted = preg_replace('/[^\d+]/', '', $value);

                    // Ensure it starts with "+"
                    if (!preg_match('/^\+/', $formatted)) {
                        $formatted = '+234' . ltrim($formatted, '0');
                    }

                    // Validate length after cleanup (7‑15 digits)
                    if (!preg_match('/^\+\d{7,15}$/', $formatted)) {
                        $fail('The phone number format is invalid.');
                    }

                    // Check uniqueness
                    if (User::where('phone', $formatted)->exists()) {
                        $fail('The phone number has already been taken.');
                    }

                    // Put formatted value back into the request so it’s saved correctly
                    request()->merge([$attribute => $formatted]);
                }
            ],
            'gender'   => ['string'],
            'state'    => ['string'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            // 👇 **Correct syntax:** each rule is a separate array element
            'captcha'  => ['required', 'captcha'],
        ]);

        $user = User::create([
            'username' => $request->username,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'gender'   => $request->gender,
            'state'    => $request->state,
            'password' => Hash::make($request->password),
        ]);

        // Send the queued welcome email
        Mail::to($user->email)->queue(new WelcomeMail($user));

        // Create a wallet with an initial balance of 10
        wallet::create(['user_id' => $user->id, 'balance' => 10]);

        event(new Registered($user));

        Auth::login($user);

     // after successful registration
$eventId = (string) Str::uuid();              // stable unique id
$signupValue = 1.0;                             // set actual value if any
$currencyCode = 'NGN';

return redirect()->route('home')->with([
    'success' => 'Registration completed successfully!',
    'registration_success' => [
        'event_id' => $eventId,
        'value'    => $signupValue,
        'currency' => $currencyCode,
        'username' => auth()->user()->username ?? ''
    ]
]);
}}
