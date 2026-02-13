<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(Request $request): View
    {
        // If intended is already set (e.g. redirected by auth middleware), don't overwrite it.
        if (! $request->session()->has('url.intended')) {
            $previous = url()->previous();

            // Avoid looping back to auth pages
            if (
                ! str_contains($previous, '/login') &&
                ! str_contains($previous, '/register') &&
                ! str_contains($previous, '/password')
            ) {
                $request->session()->put('url.intended', $previous);
            }
        }

        return view('auth.login');
    }


    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(route('trips.search'));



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
