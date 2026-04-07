<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peserta;

class HomeController extends Controller
{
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
}
