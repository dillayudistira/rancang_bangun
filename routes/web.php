<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/', function(){
  return view("landing");
});

/**
  * Route DASHBOARD
*/
use App\Http\Controllers\DashboardController;
Route::group(['middleware' => ['auth']], function () {
    Route::get('e-learning/', [DashboardController::class, 'index'])->name('dashboard');
});

/**
  * Route Kelas
*/
use App\Http\Controllers\KelasController;
Route::group(['middleware' => ['auth']], function () {
    Route::get('e-learning/kelas', [KelasController::class, 'index'])->name('kelas');
    Route::get('e-learning/kelas/create', [KelasController::class, 'create'])->name('kelas.create');
    Route::get('e-learning/kelas/list', [KelasController::class, 'list_kelas'])->name('kelas.list');
    Route::get('e-learning/kelas/edit', [KelasController::class, 'edit'])->name('kelas.edit');
    Route::post('e-learning/kelas/save', [KelasController::class, 'store'])->name('kelas.save');
    Route::put('e-learning/kelas/update/{id}', [KelasController::class, 'update'])->name('kelas.update');
    Route::delete('e-learning/kelas/delete/{id}', [KelasController::class, 'destroy'])->name('kelas.delete');
});


/**
  * Pegawai
*/
use App\Http\Controllers\GuruController;
Route::group(['middleware' => ['auth']], function () {
    Route::get('e-learning/guru', [GuruController::class, 'index'])->name('guru');
    Route::get('e-learning/guru/create', [GuruController::class, 'create'])->name('guru.create');
    Route::get('e-learning/guru/list', [GuruController::class, 'list_guru'])->name('guru.list');
    Route::get('e-learning/guru/edit', [GuruController::class, 'edit'])->name('guru.edit');
    Route::post('e-learning/guru/save', [GuruController::class, 'store'])->name('guru.save');
    Route::put('e-learning/guru/update/{id}', [GuruController::class, 'update'])->name('guru.update');
    Route::delete('e-learning/guru/delete/{id}', [GuruController::class, 'destroy'])->name('guru.delete');
});


/**
  * Kelas Siswa
*/
use App\Http\Controllers\SiswaController;
Route::group(['middleware' => ['auth']], function () {
    Route::get('e-learning/siswa', [SiswaController::class, 'index'])->name('siswa');
    Route::get('e-learning/siswa/kelas_group', [SiswaController::class, 'list_kelas_group'])->name('siswa.kelas_group');
    Route::get('e-learning/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
    Route::get('e-learning/siswa/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
    Route::post('e-learning/siswa/save', [SiswaController::class, 'store'])->name('siswa.save');
    Route::put('e-learning/siswa/update/{id}', [SiswaController::class, 'update'])->name('siswa.update');
    Route::delete('e-learning/siswa/delete/{id}', [SiswaController::class, 'destroy'])->name('siswa.delete');
});

/**
  * Media Belajar
*/
use App\Http\Controllers\MediaBelajarController;
Route::group(['middleware' => ['auth']], function () {
    Route::get('e-learning/media-belajar', [MediaBelajarController::class, 'index'])->name('media_belajar');
    Route::get('e-learning/media-belajar/create', [MediaBelajarController::class, 'create'])->name('media_belajar.create');
    Route::get('e-learning/media-belajar/list', [MediaBelajarController::class, 'list_media_belajar'])->name('media_belajar.list');
    Route::get('e-learning/media-belajar/edit', [MediaBelajarController::class, 'edit'])->name('media_belajar.edit');
    Route::post('e-learning/media-belajar/save', [MediaBelajarController::class, 'store'])->name('media_belajar.save');
    Route::put('e-learning/media-belajar/update/{id}', [MediaBelajarController::class, 'update'])->name('media_belajar.update');
    Route::delete('e-learning/media-belajar/delete/{id}', [MediaBelajarController::class, 'destroy'])->name('media_belajar.delete');
});

/**
  * Jadwal
*/
use App\Http\Controllers\JadwalController;
Route::group(['middleware' => ['auth']], function () {
    Route::get('e-learning/jadwal', [JadwalController::class, 'index'])->name('jadwal');
    Route::get('e-learning/jadwal/create', [JadwalController::class, 'create'])->name('jadwal.create');
    Route::get('e-learning/jadwal/edit', [JadwalController::class, 'edit'])->name('jadwal.edit');
    Route::post('e-learning/jadwal/save', [JadwalController::class, 'store'])->name('jadwal.save');
    Route::put('e-learning/jadwal/update/{id}', [JadwalController::class, 'update'])->name('jadwal.update');
    Route::delete('e-learning/jadwal/delete/{id}', [JadwalController::class, 'destroy'])->name('jadwal.delete');
});

/**
  * Jadwal Mengajar
*/
use App\Http\Controllers\JadwalMengajarController;
Route::group(['middleware' => ['auth']], function () {
    Route::get('e-learning/jadwal-mengajar', [JadwalMengajarController::class, 'index'])->name('jadwal_mengajar');
    Route::get('e-learning/jadwal-mengajar/mulai', [JadwalMengajarController::class, 'mulai'])->name('jadwal_mengajar.mulai');
    Route::get('e-learning/jadwal-mengajar/list-nilai', [JadwalMengajarController::class, 'list_nilai'])->name('jadwal_mengajar.list_nilai');
    Route::get('e-learning/jadwal-mengajar/absen', [JadwalMengajarController::class, 'daftar_absen'])->name('jadwal_mengajar.absen');
    Route::get('e-learning/jadwal-mengajar/export-absen', [JadwalMengajarController::class, 'export_absen'])->name('absen.export');
    Route::post('e-learning/jadwal-mengajar/save-absen', [JadwalMengajarController::class, 'save_absen'])->name('jadwal_mengajar.save_absen');
    Route::get('e-learning/jadwal-mengajar/detail-jawaban-siswa', [JadwalMengajarController::class, 'detail_jawaban_siswa'])->name('jadwal_mengajar.detail_jawaban_siswa');
});

/**
  * Jadwal Belajar
*/
use App\Http\Controllers\JadwalBelajarController;
Route::group(['middleware' => ['auth']], function () {
    Route::get('e-learning/jadwal-belajar', [JadwalBelajarController::class, 'index'])->name('jadwal_belajar');
    Route::get('e-learning/jadwal-belajar/mulai', [JadwalBelajarController::class, 'mulai'])->name('jadwal_belajar.mulai');
    Route::post('e-learning/jadwal-belajar/save_jawaban', [JadwalBelajarController::class, 'save_jawaban'])->name('jadwal_belajar.save_jawaban');
});


use App\Http\Controllers\UserController;
Route::group(['middleware' => ['auth']], function () {
    Route::get('e-learning/user', [UserController::class, 'index'])->name('user');
    Route::get('e-learning/user/data', [UserController::class, 'list_data'])->name('user.data');
    Route::get('e-learning/user/create', [UserController::class, 'create'])->name('user.create');
    Route::get('e-learning/user/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::post('e-learning/user/save', [UserController::class, 'store'])->name('user.save');
    Route::put('e-learning/user/update/{id}', [UserController::class, 'update'])->name('user.update');
    Route::delete('e-learning/user/delete/{id}', [UserController::class, 'destroy'])->name('user.delete');
});


