<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;

class GuruController extends Controller
{
    public function index() {
        $guru = Guru::all();
        return view('guru.index', compact('guru'));
    }

    public function create() {
        return view('guru.create');
    }

    public function store(Request $request) {
        $request->validate([
            'nip' => 'required|unique:t_guru',
            'nama_guru' => 'required'
        ]);
        Guru::create($request->all());
        return redirect()->route('guru.index');
    }

    public function edit($id) {
        $guru = Guru::findOrFail($id);
        return view('guru.edit', compact('guru'));
    }

    public function update(Request $request, $id) {
        Guru::findOrFail($id)->update($request->all());
        return redirect()->route('guru.index');
    }

    public function destroy($id) {
        Guru::findOrFail($id)->delete();
        return redirect()->route('guru.index');
    }
}