<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiAndre extends Model
{
    protected $table = 'table_nilai_andre';
    protected $fillable = ['siswa_id', 'pelajaran_id', 'semester', 'nilai_tugas', 'nilai_uts', 'nilai_uas', 'nilai_akhir'];

    // Relasi ke tabel Siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    // Relasi ke tabel Pelajaran
    public function pelajaran()
    {
        return $this->belongsTo(Pelajaran::class, 'pelajaran_id');
    }
}
