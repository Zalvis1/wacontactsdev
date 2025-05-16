<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException; // Import ValidationException

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();
        
         $user = Auth::user();

        if ($user->status !== 'active') {
            // Log the user out if their account is inactive
            Auth::logout();
            throw ValidationException::withMessages([
                'login' => trans('auth.inactive'),
            ]);
        }

        // Redirect based on user role
        if ($user->role === 'admin') {
            return redirect()->route('admin'); // Adjust the route as necessary
        } else {
            return redirect()->route('home'); // Adjust the route as necessary
        }

        // return redirect()->intended(route('home', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
