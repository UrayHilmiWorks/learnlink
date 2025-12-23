<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/announcements', [AnnouncementController::class, 'index'])
        ->name('announcements.index');

    Route::get('/announcements/create', [AnnouncementController::class, 'create'])
        ->name('announcements.create');

    Route::post('/announcements', [AnnouncementController::class, 'store'])
        ->name('announcements.store');

    Route::post(
            '/announcements/{announcement}/like',
            [AnnouncementController::class, 'like']
        )->name('announcements.like');

    Route::post(
        '/announcements/{announcement}/comment',
        [AnnouncementController::class, 'comment']
    )->name('announcements.comment');

    Route::delete(
        '/announcements/comments/{comment}',
        [AnnouncementController::class, 'deleteComment']
    )->name('announcements.comments.delete');

    Route::put(
        '/announcements/comments/{comment}',
        [AnnouncementController::class, 'updateComment']
    )->name('announcements.comments.update');

    Route::get('/announcements/{announcement}/edit', [AnnouncementController::class, 'edit'])
    ->name('announcements.edit');

    Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update'])
        ->name('announcements.update');

    Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])
        ->name('announcements.destroy');



});

require __DIR__.'/auth.php';
