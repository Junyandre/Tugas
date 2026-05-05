<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    //
    protected $table = 't_siswa';

    protected $fillable = ['nis', 'nama_siswa'];
}
