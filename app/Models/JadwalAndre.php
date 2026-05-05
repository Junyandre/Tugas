<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalAndre extends Model
{
    protected $table = 'table_jadwal_andre';
    protected $fillable = ['hari', 'jam_mulai', 'jam_selesai', 'kelas_id', 'pelajaran_id', 'guru_id'];

    // Relasi ke Mata Pelajaran
    public function pelajaran()
    {
        return $this->belongsTo(Pelajaran::class, 'pelajaran_id');
    }

    // Relasi ke Kelas
    public function kelas()
    {
        return $this->belongsTo(KelasAndre::class, 'kelas_id');
    }

    // Relasi ke Guru Pengajar
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }
}