<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peserta;
use App\Models\Jurusan;
use App\Models\Pendaftaran;

class HomeController extends Controller
{
    // Admin dashboard
    public function index(Request $request)
    {
        $search = $request->input('search');
        if ($search) {
            $pesertas = Peserta::with('jurusan')->where('nm_peserta', 'like', "%{$search}%")->get();
        } else {
            $pesertas = Peserta::with('jurusan')->get();
        }
        return view('home', compact('pesertas', 'search'));
    }

    // Peserta dashboard (role: peserta)
    public function pesertaDashboard()
    {
        $user     = auth()->user();
        $peserta  = $user->peserta;
        $pendaftarans = $peserta
            ? $peserta->pendaftarans()->with('jurusan')->get()
            : collect();

        return view('peserta.dashboard', compact('peserta', 'pendaftarans'));
    }
}
