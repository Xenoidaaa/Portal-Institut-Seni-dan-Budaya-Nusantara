<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\ArtworkController as AdminArtworkController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ExhibitionController as AdminExhibitionController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ArtworkController;
use App\Http\Controllers\ExhibitionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/profil', [PageController::class, 'profile'])->name('profile');
Route::get('/program-studi', [PageController::class, 'studyPrograms'])->name('study-programs.index');
Route::get('/fasilitas', [PageController::class, 'facilities'])->name('facilities.index');

Route::get('/galeri', [ArtworkController::class, 'index'])->name('artworks.index');
Route::get('/galeri/{artwork:slug}', [ArtworkController::class, 'show'])->name('artworks.show');

Route::get('/pameran', [ExhibitionController::class, 'index'])->name('exhibitions.index');
Route::get('/pameran/{exhibition:slug}', [ExhibitionController::class, 'show'])->name('exhibitions.show');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{news:slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{announcement:slug}', [AnnouncementController::class, 'show'])->name('announcements.show');

// Autentikasi admin (tanpa registrasi publik).
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.attempt');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::resource('artworks', AdminArtworkController::class)->except(['show']);
        Route::resource('exhibitions', AdminExhibitionController::class)->except(['show']);
        Route::resource('news', AdminNewsController::class)->except(['show']);
        Route::resource('announcements', AdminAnnouncementController::class)
            ->except(['show'])
            ->parameters(['announcements' => 'announcement']);
    });
});
