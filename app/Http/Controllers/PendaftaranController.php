<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\Peserta;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function index() {
        $pendaftarans = Pendaftaran::with(['peserta', 'jurusan'])->get();
        return view('pendaftaran.index', compact('pendaftarans'));
    }

    public function create() {
        $pesertas = Peserta::all();
        $jurusans = Jurusan::all();
        return view('pendaftaran.create', compact('pesertas', 'jurusans'));
    }

    public function store(Request $request) {
        $request->validate([
            'id_peserta' => 'required|exists:pesertas,id_peserta',
            'tgl_daftar' => 'required|date',
            'status' => 'required|in:Aktif,Selesai,Batal'
        ]);
        
        $peserta = Peserta::findOrFail($request->id_peserta);
        
        Pendaftaran::create([
            'id_peserta' => $request->id_peserta,
            'kd_jurusan' => $peserta->kd_jurusan,
            'tgl_daftar' => $request->tgl_daftar,
            'status'     => $request->status,
        ]);
        
        return redirect()->route('pendaftaran.index')->with('success', 'Pendaftaran berhasil ditambahkan');
    }

    public function edit($id) {
        $pendaftaran = Pendaftaran::findOrFail($id);
        $pesertas = Peserta::all();
        $jurusans = Jurusan::all();
        return view('pendaftaran.edit', compact('pendaftaran', 'pesertas', 'jurusans'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'id_peserta' => 'required|exists:pesertas,id_peserta',
            'tgl_daftar' => 'required|date',
            'status' => 'required|in:Aktif,Selesai,Batal'
        ]);
        
        $peserta = Peserta::findOrFail($request->id_peserta);
        $pendaftaran = Pendaftaran::findOrFail($id);
        
        $pendaftaran->update([
            'id_peserta' => $request->id_peserta,
            'kd_jurusan' => $peserta->kd_jurusan,
            'tgl_daftar' => $request->tgl_daftar,
            'status'     => $request->status,
        ]);
        
        return redirect()->route('pendaftaran.index')->with('success', 'Pendaftaran berhasil diubah');
    }

    public function destroy($id) {
        Pendaftaran::findOrFail($id)->delete();
        return redirect()->route('pendaftaran.index')->with('success', 'Pendaftaran berhasil dihapus');
    }
}
