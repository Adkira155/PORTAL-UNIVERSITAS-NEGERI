<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/berita', [NewsController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('berita.show');

Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('pengumuman.index');
Route::get('/pengumuman/{slug}', [AnnouncementController::class, 'show'])->name('pengumuman.show');

Route::get('/kalender-akademik', [CalendarController::class, 'index'])->name('kalender-akademik');

Route::get('/program-studi', fn () => redirect()->to(route('home').'#program-studi'))->name('program-studi');
Route::get('/fasilitas', fn () => redirect()->to(route('home').'#fasilitas'))->name('fasilitas');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:admin,editor')->group(function () {
        Route::view('/berita', 'admin.placeholder', ['title' => 'Manajemen Berita', 'description' => 'Kelola berita kampus.'])->name('berita.index');
        Route::view('/pengumuman', 'admin.placeholder', ['title' => 'Manajemen Pengumuman', 'description' => 'Kelola pengumuman resmi kampus.'])->name('pengumuman.index');
        Route::view('/kalender-akademik', 'admin.placeholder', ['title' => 'Kalender Akademik', 'description' => 'Kelola kegiatan kalender akademik.'])->name('kalender-akademik.index');
    });

    Route::middleware('role:admin')->group(function () {
        Route::view('/users', 'admin.placeholder', ['title' => 'Manajemen Pengguna', 'description' => 'Kelola akun pengguna portal admin.'])->name('users.index');
        Route::view('/program-studi', 'admin.placeholder', ['title' => 'Program Studi', 'description' => 'Kelola data program studi dan fakultas.'])->name('program-studi.index');
        Route::view('/fasilitas', 'admin.placeholder', ['title' => 'Fasilitas', 'description' => 'Kelola data fasilitas kampus.'])->name('fasilitas.index');
        Route::view('/halaman', 'admin.placeholder', ['title' => 'Halaman', 'description' => 'Kelola halaman statis situs.'])->name('halaman.index');
    });
});
