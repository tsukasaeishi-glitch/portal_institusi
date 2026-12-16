<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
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

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Resource routes can be wired up here with their respective form requests and policies
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->middleware('can:viewAny,' . \App\Models\User::class);
    Route::resource('posts', \App\Http\Controllers\Admin\PostController::class);
    Route::resource('pages', \App\Http\Controllers\Admin\PageController::class);
    Route::resource('study-programs', \App\Http\Controllers\Admin\StudyProgramController::class);
    Route::resource('facilities', \App\Http\Controllers\Admin\FacilityController::class);
    Route::resource('hero-slides', \App\Http\Controllers\Admin\HeroSlideController::class);
    Route::resource('testimonials', \App\Http\Controllers\Admin\TestimonialController::class);
    Route::resource('site-links', \App\Http\Controllers\Admin\SiteLinkController::class);
});
