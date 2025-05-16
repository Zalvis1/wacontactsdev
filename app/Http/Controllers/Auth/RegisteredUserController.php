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
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Mail\WelcomeMail; // Import the WelcomeMail class
use Illuminate\Support\Facades\Mail; // Import the Mail facade

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
         $randomNumbers = rand(1000, 9999); // Generate a random 4-digit number
        session(['random_numbers' => $randomNumbers]); // Store the random number in the session
        return view('auth.register', ['randomNumbers' => $randomNumbers]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:'.User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
'phone' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    // Remove spaces, parentheses, dashes, etc.
                    $formattedPhone = preg_replace('/[^\d+]/', '', $value);

                    // Ensure it starts with "+"
                    if (!preg_match('/^\+/', $formattedPhone)) {
                        $formattedPhone = '+234' . ltrim($formattedPhone, '0');
                    }

                    // Validate length after cleanup (7-15 digits)
                    if (!preg_match('/^\+\d{7,15}$/', $formattedPhone)) {
                        $fail('The phone number format is invalid.');
                    }

                    // Check uniqueness
                    if (User::where('phone', $formattedPhone)->exists()) {
                        $fail('The phone number has already been taken.');
                    }
                }
            ],
            'gender' => ['required', 'string'],
            'state' => ['required', 'string'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

       // Verify the random number input
        $inputNumber = $request->input('random_number');
        $randomNumbers = session('random_numbers'); // Retrieve the random number from the session
        if ($inputNumber != $randomNumbers) {
            return back()->withErrors(['captcha' => 'Verification failed. Please enter the correct number.']);
        }

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'phone' => $request->phone,
            'gender' => $request->gender,
            'state' => $request->state,
            'password' => Hash::make($request->string('password')),
        ]);
        
          // Send welcome email
        Mail::to($user->email)->queue(new WelcomeMail($user)); // Queue the welcome email

        // Create a wallet for the user with an initial balance of 10
        wallet::create(['user_id' => $user->id, 'balance' => 10]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('home', absolute: false));
    }
}
