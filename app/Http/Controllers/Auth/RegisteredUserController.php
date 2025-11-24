<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AllowedEmail;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'ndp' => ['required', 'string', 'max:255', 'unique:users'],
            'semester' => ['required', 'string', 'in:1,2,3,4,5,6'],
        ]);

        // ✅ Semak sama ada email dibenarkan atau tidak
        if (!AllowedEmail::where('email', $request->email)->exists()) {
            // Redirect back with validation error and show toast notification
            return back()
                ->withErrors(['email' => 'Email ini tidak dibenarkan untuk mendaftar. Sila hubungi admin.'])
                ->with('toast', [
                    'type' => 'error',
                    'title' => 'Pendaftaran Gagal',
                    'text' => 'Email anda tidak terdapat dalam senarai pelajar yang dibenarkan.'
                ]);
        }

    // ✅ Cipta akaun pelajar
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'ndp' => $request->ndp,
        'semester' => $request->semester,
        'role' => 'student', // default role student
    ]);

        event(new Registered($user));
        Auth::login($user);

        // Flash success toast
        session()->flash('toast', [
            'type' => 'success',
            'title' => 'Pendaftaran Berjaya',
            'text' => 'Selamat datang, ' . $user->name . '! Akaun anda telah berjaya dicipta.'
        ]);

        if (auth()->user()->role === 'admin') {
            return redirect('/admin/dashboard');
        } else {
            return redirect('/student/dashboard');
        }

    }

}
