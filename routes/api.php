<?php

use App\Http\Controllers\DropboxController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Dropbox API routes
Route::prefix('dropbox')->group(function () {
    Route::get('/list', [DropboxController::class, 'apiList']);
    Route::post('/upload', [DropboxController::class, 'apiUpload']);
    Route::delete('/delete', [DropboxController::class, 'apiDelete']);
});