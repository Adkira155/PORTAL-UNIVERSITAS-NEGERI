<?php

use App\Http\Controllers\AnnouncementController;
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

Route::get('/login', fn () => view('pages.login'))->name('login');
