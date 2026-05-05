<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KurikulumAndre extends Model
{
    protected $table = 'table_kurikulum_andre';
    protected $fillable = ['nama_kurikulum', 'tahun_aktif', 'status'];
}
