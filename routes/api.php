<?php

use Illuminate\Support\Facades\Route;
use \App\Api\Controllers\AuthController;
use \App\Api\Controllers\UserController;
use \App\Api\Controllers\NoteController;
use \App\Api\Controllers\TagsController;
use \App\Models\Note;

Route::post('/login', [AuthController::class, 'login'])->name('api.login');
Route::post('/user',[UserController::class, 'create'],)->name('api.user.create');

// Routes protégées par un token
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/notes', [NoteController::class, 'list'])->name('api.notes.list');
    Route::get('/notes/{note}', [NoteController::class, 'details'])
        ->name('api.notes.details')
        ->can('view','note');
    Route::post('/notes', [NoteController::class, 'create'])
        ->name('api.notes.create')
        ->can('create', Note::class);
    Route::put('/notes/{note}', [NoteController::class, 'update'])
        ->name('api.notes.update')
        ->can('update', 'note');
    Route::delete('/notes/{note}', [NoteController::class, 'delete'])
        ->name('api.notes.delete')
        ->can('delete', 'note');

    Route::get('/user', [UserController::class, 'show'])->name('api.user.show');
    Route::put('/user', [UserController::class, 'profile'])->name('api.user.profile');

    Route::get('/tags', [TagsController::class, 'list'])->name('api.tags.list');
    Route::post('/tags', [TagsController::class, 'create'])->name('api.tags.create');
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');
});
