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

        return redirect()->intended($this->getAuthenticatedRedirectPath());
    }

    /**
     * Get authenticated user redirect path based on role.
     */
    protected function getAuthenticatedRedirectPath(): string
    {
        $user = auth()->user();
        $role = $user->role->nama_role;

        return match ($role) {
            'super_admin' => route('dashboard.super', absolute: false),
            'admin_sekolah' => route('dashboard.admin', absolute: false),
            'kasir' => route('kasir.index', absolute: false),
            // default => route('dashboard', absolute: false),
        };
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
