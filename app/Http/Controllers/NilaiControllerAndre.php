<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NilaiAndre;
use App\Models\Siswa;     
use App\Models\Pelajaran;

class NilaiControllerAndre extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $nilai = NilaiAndre::all(); 
        
        return view('nilai_andre.index', compact('nilai'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $siswa = Siswa::all();
        $pelajaran = Pelajaran::all();
        return view('nilai_andre.create', compact('siswa', 'pelajaran'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'siswa_id' => 'required',
            'pelajaran_id' => 'required',
            'semester' => 'required',
            'nilai_tugas' => 'required|numeric',
            'nilai_uts' => 'required|numeric',
            'nilai_uas' => 'required|numeric',
        ]);

        // Hitung nilai akhir secara otomatis (Rata-rata)
        $nilai_akhir = ($request->nilai_tugas + $request->nilai_uts + $request->nilai_uas) / 3;

        NilaiAndre::create([
            'siswa_id' => $request->siswa_id,
            'pelajaran_id' => $request->pelajaran_id,
            'semester' => $request->semester,
            'nilai_tugas' => $request->nilai_tugas,
            'nilai_uts' => $request->nilai_uts,
            'nilai_uas' => $request->nilai_uas,
            'nilai_akhir' => $nilai_akhir,
        ]);

        return redirect()->route('nilai_andre.index');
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
        $nilai = NilaiAndre::findOrFail($id);
        $siswa = Siswa::all();
        $pelajaran = Pelajaran::all();
        return view('nilai_andre.edit', compact('nilai', 'siswa', 'pelajaran'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $nilai = NilaiAndre::findOrFail($id);
        
        $nilai_akhir = ($request->nilai_tugas + $request->nilai_uts + $request->nilai_uas) / 3;

        $nilai->update(array_merge($request->all(), ['nilai_akhir' => $nilai_akhir]));
        
        return redirect()->route('nilai_andre.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        NilaiAndre::findOrFail($id)->delete();
        return redirect()->route('nilai_andre.index');
    }
}
