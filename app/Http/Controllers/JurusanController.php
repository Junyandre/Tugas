<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jurusan;

class JurusanController extends Controller
{
    public function index() {
        $jurusan = Jurusan::all();
        return view('jurusan.index', compact('jurusan'));
    }

    public function create() {
        return view('jurusan.create');
    }

    public function store(Request $request) {
        $request->validate(['nama_jurusan' => 'required']);
        Jurusan::create($request->all());
        return redirect()->route('jurusan.index');
    }

    public function edit($id) {
        $jurusan = Jurusan::findOrFail($id);
        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, $id) {
        Jurusan::findOrFail($id)->update($request->all());
        return redirect()->route('jurusan.index');
    }

    public function destroy($id) {
        Jurusan::findOrFail($id)->delete();
        return redirect()->route('jurusan.index');
    }
}