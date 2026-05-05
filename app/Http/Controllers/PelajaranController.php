<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelajaran;

class PelajaranController extends Controller
{
    public function index() {
        $pelajaran = Pelajaran::all();
        return view('pelajaran.index', compact('pelajaran'));
    }

    public function create() {
        return view('pelajaran.create');
    }

    public function store(Request $request) {
        $request->validate(['nama_pelajaran' => 'required']);
        Pelajaran::create($request->all());
        return redirect()->route('pelajaran.index');
    }

    public function edit($id) {
        $pelajaran = Pelajaran::findOrFail($id);
        return view('pelajaran.edit', compact('pelajaran'));
    }

    public function update(Request $request, $id) {
        Pelajaran::findOrFail($id)->update($request->all());
        return redirect()->route('pelajaran.index');
    }

    public function destroy($id) {
        Pelajaran::findOrFail($id)->delete();
        return redirect()->route('pelajaran.index');
    }
}