<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class PesertaController extends Controller
{
    public function index() {
        $pesertas = Peserta::with('jurusan')->get();
        return view('peserta.index', compact('pesertas'));
    }

    public function create() {
        $jurusans = Jurusan::all();
        return view('peserta.create', compact('jurusans'));
    }

    public function store(Request $request) {
        $request->validate([
            'kd_jurusan' => 'required|exists:jurusans,kd_jurusan',
            'nm_peserta' => 'required',
            'jekel' => 'required|in:L,P',
            'alamat' => 'required',
            'no_hp' => 'required'
        ]);
        Peserta::create($request->all());
        return redirect()->route('peserta.index')->with('success', 'Peserta berhasil ditambahkan');
    }

    public function edit($id) {
        $peserta = Peserta::findOrFail($id);
        $jurusans = Jurusan::all();
        return view('peserta.edit', compact('peserta', 'jurusans'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'kd_jurusan' => 'required|exists:jurusans,kd_jurusan',
            'nm_peserta' => 'required',
            'jekel' => 'required|in:L,P',
            'alamat' => 'required',
            'no_hp' => 'required'
        ]);
        $peserta = Peserta::findOrFail($id);
        $peserta->update($request->all());
        return redirect()->route('peserta.index')->with('success', 'Peserta berhasil diubah');
    }

    public function destroy($id) {
        Peserta::findOrFail($id)->delete();
        return redirect()->route('peserta.index')->with('success', 'Peserta berhasil dihapus');
    }
}
