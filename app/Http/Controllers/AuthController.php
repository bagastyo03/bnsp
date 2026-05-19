<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return $this->redirectByRole();
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau password salah.']);
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }
        $jurusans = \App\Models\Jurusan::all();
        return view('auth.register', compact('jurusans'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'nm_peserta' => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:6|confirmed',
            'jekel'      => 'required|in:L,P',
            'no_hp'      => 'required',
            'alamat'     => 'required',
            'kd_jurusan' => 'required|exists:jurusans,kd_jurusan',
        ]);

        // Buat data peserta
        $peserta = \App\Models\Peserta::create([
            'nm_peserta' => $request->nm_peserta,
            'jekel'      => $request->jekel,
            'no_hp'      => $request->no_hp,
            'alamat'     => $request->alamat,
            'kd_jurusan' => $request->kd_jurusan,
        ]);

        // Buat akun user
        $user = \App\Models\User::create([
            'name'       => $request->nm_peserta,
            'email'      => $request->email,
            'password'   => \Illuminate\Support\Facades\Hash::make($request->password),
            'role'       => 'peserta',
            'id_peserta' => $peserta->id_peserta,
        ]);

        // Login otomatis setelah register
        Auth::login($user);

        return redirect()->route('peserta.dashboard')->with('success', 'Pendaftaran berhasil. Selamat datang!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda berhasil keluar.');
    }

    private function redirectByRole()
    {
        return match (Auth::user()->role) {
            'admin'   => redirect()->route('home'),
            'peserta' => redirect()->route('peserta.dashboard'),
            default   => redirect()->route('login'),
        };
    }
}
