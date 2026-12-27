<?php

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

// Placeholder aman tahap publik; autentikasi admin akan diaktifkan pada tahap berikutnya.
Route::view('/admin/login', 'admin.login-placeholder')->name('admin.login');
