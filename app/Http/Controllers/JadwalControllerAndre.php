<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JadwalAndre;
use App\Models\KelasAndre;
use App\Models\Pelajaran; // Pastikan nama model sesuai di proyekmu
use App\Models\Guru;

class JadwalControllerAndre extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $jadwal = JadwalAndre::all(); 
        
        return view('jadwal_andre.index', compact('jadwal'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $kelas = KelasAndre::all();
        $pelajaran = Pelajaran::all();
        $guru = Guru::all();
        return view('jadwal_andre.create', compact('kelas', 'pelajaran', 'guru'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'kelas_id' => 'required',
            'pelajaran_id' => 'required',
            'guru_id' => 'required',
        ]);

        JadwalAndre::create($request->all());
        return redirect()->route('jadwal_andre.index');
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
        $jadwal = JadwalAndre::findOrFail($id);
        $kelas = KelasAndre::all();
        $pelajaran = Pelajaran::all();
        $guru = Guru::all();
        return view('jadwal_andre.edit', compact('jadwal', 'kelas', 'pelajaran', 'guru'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $jadwal = JadwalAndre::findOrFail($id);
        $jadwal->update($request->all());
        return redirect()->route('jadwal_andre.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        
    }
}
