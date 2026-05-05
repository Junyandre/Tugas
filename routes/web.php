<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KurikulumControllerAndre;
use App\Http\Controllers\KelasControllerAndre;
use App\Http\Controllers\JadwalControllerAndre;
use App\Http\Controllers\NilaiControllerAndre;
use App\Http\Controllers\SiswaController;  
use App\Http\Controllers\GuruController;
use App\Http\Controllers\PelajaranController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('kurikulum_andre', KurikulumControllerAndre::class);
Route::resource('kelas_andre', KelasControllerAndre::class);
Route::resource('jadwal_andre', JadwalControllerAndre::class);
Route::resource('nilai_andre', NilaiControllerAndre::class);
Route::resource('siswa', SiswaController::class);
Route::resource('pelajaran', PelajaranController::class);
Route::resource('guru', GuruController::class);
Route::resource('jurusan', JurusanController::class);
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');