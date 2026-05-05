<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KelasAndre extends Model
{
protected $table = 'table_kelas_andre';
protected $fillable = ['nama_kelas', 'tingkat', 'jurusan_id', 'guru_id'];


    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_id');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }
}
