<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index() {
        $jurusans = Jurusan::all();
        return view('jurusan.index', compact('jurusans'));
    }

    public function create() { return view('jurusan.create'); }

    public function store(Request $request) {
        $request->validate([
            'kd_jurusan' => 'required|unique:jurusans,kd_jurusan',
            'nm_jurusan' => 'required',
            'durasi' => 'required',
            'biaya' => 'required|numeric'
        ]);
        Jurusan::create($request->all());
        return redirect()->route('jurusan.index')->with('success', 'Jurusan berhasil ditambahkan');
    }

    public function edit($id) {
        $jurusan = Jurusan::findOrFail($id);
        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'nm_jurusan' => 'required',
            'durasi' => 'required',
            'biaya' => 'required|numeric'
        ]);
        $jurusan = Jurusan::findOrFail($id);
        $jurusan->update($request->except(['kd_jurusan']));
        return redirect()->route('jurusan.index')->with('success', 'Jurusan berhasil diubah');
    }

    public function destroy($id) {
        Jurusan::findOrFail($id)->delete();
        return redirect()->route('jurusan.index')->with('success', 'Jurusan berhasil dihapus');
    }
}
