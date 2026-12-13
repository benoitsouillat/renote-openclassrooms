<?php

use Illuminate\Support\Facades\Route;
use \App\Api\Controllers\AuthController;
use \App\Api\Controllers\UserController;
use \App\Api\Controllers\NoteController;
//use \App\Api\Controllers\TagsController;

Route::post('/login', [AuthController::class, 'login'])->name('api.login');
Route::post('/users',[UserController::class, 'create'],)->name('api.users.create');

// Routes protégées par un token
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/notes', [NoteController::class, 'list'])->name('api.notesList');
});
