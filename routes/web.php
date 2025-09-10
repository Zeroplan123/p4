<?php
use App\Http\Controllers\pegawaiController;
use App\Http\Controllers\GolonganController;
use App\Http\Controllers\gajiController;
use App\Http\Controllers\lemburController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});


Route::get('pegawai', [pegawaiController::class, 'index']);

Route::get('golongan', [GolonganController::class, 'index']);
Route::get('gaji', [gajiController::class, 'index']);
Route::get('/lembur', [lemburController::class, 'index']);
Route::get('pegawai/tambah', [pegawaiController::class, 'tambah']);
Route::post('pegawai/storetambah', [pegawaiController::class, 'storetambah']);
Route::get('golongan/tambah', [GolonganController::class, 'tambah']);
Route::post('golongan/storetambah', [GolonganController::class, 'storetambah']);
Route::get('lembur/tambah', [lemburController::class, 'tambah']);
Route::post('lembur/storetambah', [lemburController::class, 'storetambah']);
Route::get('gaji/tambah', [gajiController::class, 'tambah']);
Route::post('gaji/storetambah', [gajiController::class, 'storetambah']);
Route::get('/pegawai/edit/{id}', [pegawaiController::class, 'edit']);
Route::post('/pegawai/update', [pegawaiController::class, 'storeupdate']);
Route::get('/golongan/edit/{id}', [GolonganController::class, 'edit']);
Route::post('/golongan/update', [GolonganController::class, 'storeupdate']);
Route::get('/lembur/edit/{id}', [lemburController::class, 'edit']);
Route::post('/lembur/update', [lemburController::class, 'storeupdate']);
Route::get('/lembur/edit/{id}', [lemburController::class, 'edit']);
Route::post('/lembur/update', [lemburController::class, 'storeupdate']);
Route::get('/gaji/edit/{id}', [gajiController::class, 'edit']);
Route::post('/gaji/update', [gajiController::class, 'storeupdate']);
Route::post('/pegawai/hapus/{id}', [pegawaiController::class, 'hapus'])->name('pegawai.hapus');
Route::post('/gaji/hapus/{id}', [gajiController::class, 'hapus'])->name('gaji.hapus');
Route::post('/lembur/hapus/{id}', [lemburController::class, 'hapus'])->name('lembur.hapus');
Route::post('/golongan/hapus/{id}', [GolonganController::class, 'hapus'])->name('golongan.hapus');

