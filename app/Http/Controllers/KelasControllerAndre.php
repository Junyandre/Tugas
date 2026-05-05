<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KelasAndre;
use App\Models\Guru; 
use App\Models\Jurusan;

class KelasControllerAndre extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $kelas = KelasAndre::all(); 
        
        return view('kelas_andre.index', compact('kelas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $guru = Guru::all();
        $jurusan = Jurusan::all();
        return view('kelas_andre.create', compact('guru', 'jurusan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'nama_kelas' => 'required',
            'tingkat' => 'required',
            'jurusan_id' => 'required',
            'guru_id' => 'required',
        ]);

        KelasAndre::create($request->all()); 
        return redirect()->route('kelas_andre.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $kelas = KelasAndre::findOrFail($id);
        $guru = Guru::all();
        $jurusan = Jurusan::all();
        return view('kelas_andre.edit', compact('kelas', 'guru', 'jurusan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $kelas = KelasAndre::findOrFail($id);
        $kelas->update($request->all());
        return redirect()->route('kelas_andre.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        KelasAndre::findOrFail($id)->delete();
        return redirect()->route('kelas_andre.index');
    }
}
