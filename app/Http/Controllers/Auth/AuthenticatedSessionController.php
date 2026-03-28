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

        $user = auth()->user();

if ($user->hasRole('Admin')) {
    return redirect()->route('admin.dashboard');
} elseif ($user->hasRole('Doctor')) {
    return redirect()->route('doctor.dashboard');
} elseif ($user->hasRole('Nurse')) {
    return redirect()->route('nurse.dashboard');
} elseif ($user->hasRole('Pharmacist')) {
    return redirect()->route('pharmacist.dashboard');
} elseif ($user->hasRole('HR Staff')) {
    return redirect()->route('hr.dashboard');
} elseif ($user->hasRole('Receptionist')) {
    return redirect()->route('receptionist.dashboard');
}

return redirect()->route('dashboard');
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
