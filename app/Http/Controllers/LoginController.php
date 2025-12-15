<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Socialite;
use App\Models\wallet;

class LoginController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }


    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->user();

        // Find or create user
        $user = User::firstOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'username' => $googleUser->getName(),
                'password' => bcrypt('random-password'),
                'provider_name' => 'google',
                'provider_id'   => $googleUser->getId(),
                'phone'    => '',
        'gender'   => '',
        'state'    => '',
            ]
        );


        // Create a wallet with an initial balance of 10
        wallet::create(['user_id' => $user->id, 'balance' => 10]);

        Auth::login($user);

    if (
    empty($user->state) ||
    empty($user->phone) ||
    empty($user->gender)
) {
    return redirect('/complete-profile');
}


        return redirect('/home');
    }
}

