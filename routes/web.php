<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\AcademicEventController as AdminAcademicEventController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/berita', [NewsController::class, 'index'])->name('berita.index');
Route::get('/berita/{news:slug}', [NewsController::class, 'show'])->name('berita.show');

Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('pengumuman.index');
Route::get('/pengumuman/{announcement:slug}', [AnnouncementController::class, 'show'])->name('pengumuman.show');

Route::get('/kalender-akademik', [CalendarController::class, 'index'])->name('kalender-akademik');

Route::get('/halaman/{page:slug}', [PageController::class, 'show'])->name('halaman.show');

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
        Route::resource('berita', AdminNewsController::class)
            ->except(['show'])
            ->parameters(['berita' => 'news']);

        Route::resource('pengumuman', AdminAnnouncementController::class)
            ->except(['show'])
            ->parameters(['pengumuman' => 'announcement']);

        Route::resource('kalender-akademik', AdminAcademicEventController::class)
            ->except(['show'])
            ->parameters(['kalender-akademik' => 'academicEvent']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('users', AdminUserController::class)->except(['show']);

        Route::resource('program-studi', AdminStudyProgramController::class)
            ->except(['show'])
            ->parameters(['program-studi' => 'studyProgram']);

        Route::resource('fasilitas', AdminFacilityController::class)
            ->except(['show'])
            ->parameters(['fasilitas' => 'facility']);

        Route::resource('halaman', AdminPageController::class)
            ->except(['show'])
            ->parameters(['halaman' => 'page']);
    });
});
