<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Redirect root ke login
Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->is_admin == 1) {
            return redirect('/admin/dashboard');
        }
        return redirect('/home');
    }
    return redirect('/login');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'registerPage'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// User Routes
Route::middleware(['auth', 'isUser'])->group(function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/announcements', [App\Http\Controllers\User\AnnouncementController::class, 'index']);
    Route::get('/announcements/{id}', [App\Http\Controllers\User\AnnouncementController::class, 'show']);
    Route::get('/albums', [App\Http\Controllers\User\AlbumController::class, 'index']);
    Route::get('/albums/{id}', [App\Http\Controllers\User\AlbumController::class, 'show']);
    Route::get('/members', [App\Http\Controllers\User\MemberController::class, 'index']);
    Route::get('/members/{id}', [App\Http\Controllers\User\MemberController::class, 'show']);
    Route::get('/profile', [App\Http\Controllers\User\ProfileController::class, 'index']);
    Route::put('/profile', [App\Http\Controllers\User\ProfileController::class, 'update']);
    Route::get('/songs', [App\Http\Controllers\User\SongController::class, 'index']);
    Route::get('/songs/{id}', [App\Http\Controllers\User\SongController::class, 'show']);
    // Favorites
    Route::post('/favorites/song/{id}', [App\Http\Controllers\User\FavoriteController::class, 'toggleSong']);
    Route::post('/favorites/album/{id}', [App\Http\Controllers\User\FavoriteController::class, 'toggleAlbum']);
    Route::post('/favorites/member/{id}', [App\Http\Controllers\User\FavoriteController::class, 'toggleMember']);
});

// Admin Routes
Route::middleware(['auth', 'isAdmin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');

    // Announcements
    Route::get('/announcements', [App\Http\Controllers\Admin\AnnouncementController::class, 'index']);
    Route::get('/announcements/create', [App\Http\Controllers\Admin\AnnouncementController::class, 'create']);
    Route::post('/announcements', [App\Http\Controllers\Admin\AnnouncementController::class, 'store']);
    Route::get('/announcements/{id}/edit', [App\Http\Controllers\Admin\AnnouncementController::class, 'edit']);
    Route::put('/announcements/{id}', [App\Http\Controllers\Admin\AnnouncementController::class, 'update']);
    Route::delete('/announcements/{id}', [App\Http\Controllers\Admin\AnnouncementController::class, 'destroy']);

    // Members
    Route::get('/members', [App\Http\Controllers\Admin\MemberController::class, 'index']);
    Route::get('/members/create', [App\Http\Controllers\Admin\MemberController::class, 'create']);
    Route::post('/members', [App\Http\Controllers\Admin\MemberController::class, 'store']);
    Route::get('/members/{id}/edit', [App\Http\Controllers\Admin\MemberController::class, 'edit']);
    Route::put('/members/{id}', [App\Http\Controllers\Admin\MemberController::class, 'update']);
    Route::delete('/members/{id}', [App\Http\Controllers\Admin\MemberController::class, 'destroy']);

    // Albums
    Route::get('/albums', [App\Http\Controllers\Admin\AlbumController::class, 'index']);
    Route::get('/albums/create', [App\Http\Controllers\Admin\AlbumController::class, 'create']);
    Route::post('/albums', [App\Http\Controllers\Admin\AlbumController::class, 'store']);
    Route::get('/albums/{id}/edit', [App\Http\Controllers\Admin\AlbumController::class, 'edit']);
    Route::put('/albums/{id}', [App\Http\Controllers\Admin\AlbumController::class, 'update']);
    Route::delete('/albums/{id}', [App\Http\Controllers\Admin\AlbumController::class, 'destroy']);

    // Songs
    Route::get('/songs', [App\Http\Controllers\Admin\SongController::class, 'index']);
    Route::get('/songs/create', [App\Http\Controllers\Admin\SongController::class, 'create']);
    Route::post('/songs', [App\Http\Controllers\Admin\SongController::class, 'store']);
    Route::get('/songs/{id}/edit', [App\Http\Controllers\Admin\SongController::class, 'edit']);
    Route::put('/songs/{id}', [App\Http\Controllers\Admin\SongController::class, 'update']);
    Route::delete('/songs/{id}', [App\Http\Controllers\Admin\SongController::class, 'destroy']);
    // Bunnies
    Route::get('/bunnies', [App\Http\Controllers\Admin\BunniesController::class, 'index']);
    Route::get('/bunnies/{id}', [App\Http\Controllers\Admin\BunniesController::class, 'show']);
});
