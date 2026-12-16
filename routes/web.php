<?php

use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

Route::controller(PortalController::class)->group(function () {
    Route::get('/', 'home')->name('portal.home');
    Route::get('/profil', 'profile')->name('portal.profile');
    Route::get('/program-studi', 'studyPrograms')->name('portal.programs');
    Route::get('/fasilitas', 'facilities')->name('portal.facilities');
    Route::get('/berita', 'posts')->name('portal.news.index');
    Route::get('/berita/{slug}', 'postDetail')->name('portal.news.show');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::resource('posts', PostController::class)->except(['show']);
    Route::resource('pages', PageController::class)->only(['index', 'edit', 'update']);
    Route::resource('study-programs', StudyProgramController::class)->except(['show']);
    Route::resource('facilities', FacilityController::class)->except(['show']);
    Route::resource('hero-slides', HeroSlideController::class)->except(['show']);
    Route::resource('testimonials', TestimonialController::class)->except(['show']);
    Route::resource('site-links', SiteLinkController::class)->except(['show']);
    Route::resource('users', UserController::class)->except(['show']);
});
