<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\KelasAndre;

class SiswaController extends Controller
{
    public function index() {
        
        $siswa = Siswa::all();
        return view('siswa.index', compact('siswa'));
    }

    public function create() {

        $kelas = KelasAndre::all();

        return view('siswa.create', compact('kelas'));
    }

    public function store(Request $request) {
        $request->validate([
            'nis' => 'required|unique:t_siswa',
            'nama_siswa' => 'required'
        ]);
        Siswa::create($request->all());
        return redirect()->route('siswa.index')->with('success', 'Data Siswa berhasil ditambah');
    }

    public function edit($id) {
        $siswa = Siswa::findOrFail($id);

        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, $id) {
        $request->validate(['nis' => 'required', 'nama_siswa' => 'required']);
        Siswa::findOrFail($id)->update($request->all());
        return redirect()->route('siswa.index');
    }

    public function destroy($id) {
        Siswa::findOrFail($id)->delete();
        return redirect()->route('siswa.index');
    }
}
