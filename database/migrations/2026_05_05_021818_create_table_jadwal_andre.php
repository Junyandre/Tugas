<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('table_jadwal_andre', function (Blueprint $table) {
            $table->id();

            $table->string('hari'); 
        $table->time('jam_mulai'); 
        $table->time('jam_selesai'); 
        
        
        $table->unsignedBigInteger('kelas_id'); 
        $table->unsignedBigInteger('pelajaran_id'); 
        $table->unsignedBigInteger('guru_id');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_jadwal_andre');
    }
};
