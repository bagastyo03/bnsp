<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Daftar semua akun user (hanya admin)
    public function index()
    {
        $users = User::with('peserta')->orderBy('role')->get();
        return view('users.index', compact('users'));
    }

    // Form buat akun peserta
    public function create()
    {
        // Peserta yang belum punya akun
        $pesertas = Peserta::whereDoesntHave('user')->get();
        return view('users.create', compact('pesertas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:6|confirmed',
            'role'       => 'required|in:admin,peserta',
            'id_peserta' => 'nullable|exists:pesertas,id_peserta',
        ]);

        User::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => $request->role,
            'id_peserta' => $request->role === 'peserta' ? $request->id_peserta : null,
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Akun berhasil dibuat.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }
        $user->delete();
        return redirect()->route('users.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}
