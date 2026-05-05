<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KurikulumAndre;

class KurikulumControllerAndre extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $kurikulum = KurikulumAndre::all(); 
        
        return view('kurikulum_andre.index', compact('kurikulum'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('kurikulum_andre.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'nama_kurikulum' => 'required',
            'tahun_aktif' => 'required',
            'status' => 'required'
        ]);

        KurikulumAndre::create([
            'nama_kurikulum' => $request->nama_kurikulum,
            'tahun_aktif' => $request->tahun_aktif,
            'status' => ($request->status == 'Aktif') ? 1 : 0,
        ]);

        return redirect()->route('kurikulum_andre.index');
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
        $kurikulum = KurikulumAndre::findOrFail($id);
    return view('kurikulum_andre.edit', compact('kurikulum'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request->validate([
        'nama_kurikulum' => 'required',
        'tahun_aktif' => 'required',
        'status' => 'required'
    ]);

    $kurikulum = KurikulumAndre::findOrFail($id);
    $kurikulum->update([
        'nama_kurikulum' => $request->nama_kurikulum,
        'tahun_aktif' => $request->tahun_aktif,
        'status' => ($request->status == 'Aktif') ? 1 : 0,
    ]);

    return redirect()->route('kurikulum_andre.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $kurikulum = KurikulumAndre::findOrFail($id);
    $kurikulum->delete(); // Menghapus data dari tabel

    return redirect()->route('kurikulum_andre.index');
    }
}
