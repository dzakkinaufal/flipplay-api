<?php

use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// parameters() dipakai karena Laravel menyingularkan "media" menjadi "medium",
// sehingga route model binding ke $media tidak jalan tanpa ini.
Route::apiResource('media', MediaController::class)
    ->parameters(['media' => 'media']);

Route::get('/users', [UserController::class, 'index']);
Route::get('/users/{user}/collection', [UserController::class, 'collection']);
Route::post('/users/{user}/collection', [UserController::class, 'addToCollection']);
Route::delete('/users/{user}/collection/{media}', [UserController::class, 'removeFromCollection']);
