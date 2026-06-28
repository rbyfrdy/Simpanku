<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TabunganController;
use App\Http\Controllers\TargetController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GrupController;

/*
|--------------------------------------------------------------------------
| SIMPANKU - Web Routes
|--------------------------------------------------------------------------
*/

// Root redirect
Route::get('/', fn() => redirect()->route('login'));

// ==================== Auth (Guest Only) ====================
Route::middleware('guest.check')->group(function () {
    Route::get('/login',    [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login',   [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register',[AuthController::class, 'register'])->name('register.post');
    // Grup Tabungan Bersama
Route::get('/grup',                          [GrupController::class, 'index'])->name('grup.index');
Route::get('/grup/buat',                     [GrupController::class, 'create'])->name('grup.create');
Route::post('/grup',                         [GrupController::class, 'store'])->name('grup.store');
Route::get('/grup/join',                     [GrupController::class, 'joinForm'])->name('grup.join');
Route::post('/grup/join',                    [GrupController::class, 'join'])->name('grup.join.post');
Route::post('/grup/join-pakai-nama',         [GrupController::class, 'joinPakaiNama'])->name('grup.join.pakai');
Route::get('/grup/{id}',                     [GrupController::class, 'show'])->name('grup.show');
Route::get('/grup/{id}/edit',                [GrupController::class, 'edit'])->name('grup.edit');
Route::put('/grup/{id}',                     [GrupController::class, 'update'])->name('grup.update');
Route::post('/grup/{id}/setor',              [GrupController::class, 'setor'])->name('grup.setor');
Route::delete('/grup/{grupId}/setor/{id}',   [GrupController::class, 'hapusSetoran'])->name('grup.setor.hapus');
Route::delete('/grup/{id}/keluar',           [GrupController::class, 'keluar'])->name('grup.keluar');
Route::get('/grup/{id}/anggota-search',      [GrupController::class, 'cariAnggota'])->name('grup.anggota.search');
});

// Logout (boleh kapan saja)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==================== Halaman Terproteksi ====================
Route::middleware('auth.check')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Tabungan — Tambah & Tarik
    Route::get('/tambah',  [TabunganController::class, 'addForm'])->name('tabungan.add');
    Route::post('/tambah', [TabunganController::class, 'store'])->name('tabungan.store');

    Route::get('/tarik',   [TabunganController::class, 'tarikForm'])->name('tabungan.tarik');
    Route::post('/tarik',  [TabunganController::class, 'tarik'])->name('tabungan.tarik.post');

    // Tabungan — Edit & Hapus
    Route::get('/tabungan/{id}/edit', [TabunganController::class, 'edit'])->name('tabungan.edit');
    Route::put('/tabungan/{id}',      [TabunganController::class, 'update'])->name('tabungan.update');
    Route::delete('/tabungan/{id}',   [TabunganController::class, 'destroy'])->name('tabungan.destroy');

    // Target Impian
    Route::get('/target',            [TargetController::class, 'index'])->name('target.index');
    Route::post('/target',           [TargetController::class, 'store'])->name('target.store');
    Route::get('/target/{id}/edit',  [TargetController::class, 'edit'])->name('target.edit');
    Route::put('/target/{id}',       [TargetController::class, 'update'])->name('target.update');
    Route::delete('/target/{id}',    [TargetController::class, 'destroy'])->name('target.destroy');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');

    // Profil
    Route::get('/profile',  [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
