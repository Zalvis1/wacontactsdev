<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\WelcomeMail;

class AuthController extends Controller
{
    /**
     * Handle API registration.
     */
    public function register(Request $request)
    {
        $request->validate([
            'username'        => ['required', 'string', 'max:255', 'unique:users,username'],
            'fullname'        => ['required', 'string', 'max:255'],
            'email'           => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone'           => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    $formatted = preg_replace('/[^\d+]/', '', $value);
                    if (!preg_match('/^\+/', $formatted)) {
                        $formatted = '+234' . ltrim($formatted, '0');
                    }
                    if (!preg_match('/^\+\d{7,15}$/', $formatted)) {
                        $fail('The phone number format is invalid.');
                    }
                    if (User::where('phone', $formatted)->exists()) {
                        $fail('The phone number has already been taken.');
                    }
                    request()->merge([$attribute => $formatted]);
                }
            ],
            'gender'          => ['nullable', 'string'],
            'state'           => ['nullable', 'string'],
            'password'        => ['required', 'confirmed', 'min:6'],
            'profile_picture' => ['nullable', 'string'], // URL or base64 string
            'account_type' => ['required', 'string', 'in:buyer,seller'],
        ]);

        $user = User::create([
            'username'        => $request->username,
            'fullname'        => $request->fullname,
            'email'           => $request->email,
            'phone'           => $request->phone,
            'gender'          => $request->gender,
            'state'           => $request->state,
            'profile_picture' => $request->profile_picture ?? null,
            'account_type'    => $request->account_type ?? 'buyer',
            'password'        => Hash::make($request->password),
        ]);

        // Send the queued welcome email
        Mail::to($user->email)->queue(new WelcomeMail($user));

        // Create wallet
        wallet::create([
            'user_id' => $user->id,
            'balance' => 10
        ]);

        // Generate API token
        $token = $user->createToken('api-token')->plainTextToken;

        // Registration event info
        $eventId = (string) Str::uuid();
        $signupValue = 1.0;
        $currencyCode = 'NGN';

        return response()->json([
            'message'  => 'Registration completed successfully!',
            'user'     => $user,
            'token'    => $token,
            'registration_event' => [
                'event_id' => $eventId,
                'value'    => $signupValue,
                'currency' => $currencyCode,
                'username' => $user->username,
            ]
        ], 201);
    }
}
