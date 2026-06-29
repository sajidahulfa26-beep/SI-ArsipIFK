<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

public function login(Request $request)
{
    $request->validate([
        'username' => 'required|string',
        'password' => 'required|string',
    ], [
        'username.required' => 'Username wajib diisi.',
        'password.required' => 'Password wajib diisi.',
    ]);

    // Cari user berdasarkan username secara manual
    $user = \App\Models\User::where('username', $request->username)
                            ->where('is_active', true)
                            ->first();

    // Cek user ada dan password cocok
    if (!$user || !\Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
        return back()
            ->withInput($request->only('username'))
            ->withErrors(['login_error' => 'Username atau password salah, atau akun tidak aktif.']);
    }

    // Login manual dengan Auth::login()
    \Illuminate\Support\Facades\Auth::login($user, $request->boolean('remember'));
    $request->session()->regenerate();

    return redirect()->route('dashboard')
        ->with('success', 'Selamat datang, ' . $user->name . '!');
}

    public function logout(Request $request)
    {
        $user = Auth::user();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($user) {
            $this->logActivity($user, 'Logout', 'Keluar dari sistem.');
        }

        return redirect()->route('login')->with('success', 'Berhasil keluar.');
    }

    private function logActivity(User $user, string $action, ?string $description = null): void
    {
        \App\Models\ActivityLog::create([
            'user_id' => $user->id,
            'action' => $action,
            'description' => $description,
        ]);
    }
}

