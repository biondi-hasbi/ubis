<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        // Jika kamu tidak pakai NIP/username, ganti 'identifier' menjadi 'email' dan hapus deteksi di bawah
        $validated = $request->validate([
            'identifier' => ['required','string','max:255'], // email atau username/NIP
            'password'   => ['required','string','min:6','max:128'],
        ]);

        $remember = (bool) $request->boolean('remember');

        // Deteksi login pakai email atau username/NIP
        $field = filter_var($validated['identifier'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        // Jika kamu pakai 'nip' sebagai kolom, ganti $field = 'nip';

        $credentials = [
            $field    => $validated['identifier'],
            'password'=> $validated['password'],
        ];

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate(); // mencegah session fixation
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'identifier' => 'Kredensial tidak sesuai.',
        ])->onlyInput('identifier');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('status', 'Anda telah keluar.');
    }
}
