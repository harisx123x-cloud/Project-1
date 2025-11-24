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
        // Proses login Breeze
        $request->authenticate();

        // Regenerate session selepas login
        $request->session()->regenerate();

        // Dapatkan user yang login
        $user = Auth::user();

        // Flash welcome toast
        session()->flash('toast', [
            'type' => 'success',
            'title' => 'Selamat Datang',
            'text' => 'Halo, ' . $user->name . '! Anda berjaya log masuk.',
            'timer' => 2000,
            'position' => 'top-end',
            'toast' => true,
        ]);

        // Semak role user dan redirect
        if ($user->role === 'admin') {
            return redirect()->intended('/admin/dashboard');
        }

        if ($user->role === 'student') {
            return redirect()->intended('/student/dashboard');
        }

        // fallback — kalau tiada role
        return redirect()->intended('/');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // Redirect with a query param so we can show a logout toast (session is invalidated)
        return redirect('/?toast=logged_out');
    }
}
