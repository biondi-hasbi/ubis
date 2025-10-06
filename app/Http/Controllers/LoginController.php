<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Tampilkan form login.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->intended('/');
        }
        return view('auth.login');
    }

    /**
     * Proses login (NIP atau Email).
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'login'    => ['required', 'string'], // NIP atau Email
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Harus diisi (NIP atau Email).',
            'password.required' => 'Password wajib diisi.',
        ]);

        $login = trim($data['login']);

        // Helper dari model: cari by email (case-insensitive) atau NIP
        $user = User::findForLogin($login);

        if (!$user || !Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'login' => 'NIP/Email atau password salah.',
            ]);
        }

        // Login tanpa remember (karena kolom remember_token tidak ada)
        Auth::login($user, false);
        $request->session()->regenerate();

        // Update last_login
        $user->last_login = now();
        $user->save();

        return redirect()->intended('/');
    }

    /**
     * Logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('status', 'Berhasil logout.');
    }
}
