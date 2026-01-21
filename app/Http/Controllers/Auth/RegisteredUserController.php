<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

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
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],
    ]);

    // DETEKSI ROLE - Paksa huruf kecil untuk menghindari error typo
    $email = strtolower($request->email);
    $role = 'donatur';
    $lembaga = null;

    if (str_ends_with($email, '@lembaga.org')) {
        $role = 'relawan';
        $lembaga = $request->lembaga ?? 'Lembaga Umum';
    }

    $user = \App\Models\User::create([
        'name' => $request->name,
        'email' => $email,
        'password' => \Illuminate\Support\Facades\Hash::make($request->password),
        'role' => $role,
        'lembaga' => $lembaga,
    ]);

    event(new \Illuminate\Auth\Events\Registered($user));
    \Illuminate\Support\Facades\Auth::login($user);

    // REDIRECT BERDASARKAN ROLE (Gunakan Link Langsung)
    if ($user->role === 'relawan') {
        return redirect('/relawan/dashboard');
    }

    return redirect('/donatur/dashboard');
}
}
