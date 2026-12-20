<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'login' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string'],
        ]);

        $login = Str::lower(trim($data['login']));
        $throttleKey = $login.'|'.$request->ip();

        // Batasi percobaan: 5x gagal per menit
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'login' => 'Terlalu banyak percobaan. Coba lagi dalam '.RateLimiter::availableIn($throttleKey).' detik.',
            ]);
        }

        // Boleh login dengan username atau email
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $ok = Auth::attempt(
            [$field => $login, 'password' => $data['password'], 'is_active' => true],
            $request->boolean('remember'),
        );

        if (! $ok) {
            RateLimiter::hit($throttleKey, 60);
            throw ValidationException::withMessages(['login' => 'Username/email atau password salah, atau akun dinonaktifkan.']);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        // Admin ke panel admin, customer ke beranda
        return Auth::user()->isAdmin()
            ? redirect()->intended(route('admin.dashboard'))
            : redirect()->intended(route('home'))->with('status', 'Selamat datang, '.Auth::user()->name.'!');
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'Anda sudah keluar.');
    }
}
