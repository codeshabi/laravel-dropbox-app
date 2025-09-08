<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DropboxController;

ROUTE::get('/', function () {
    return view('welcome');
});





// Dropbox routes
Route::prefix('dropbox')->group(function () {
    Route::get('/', [DropboxController::class, 'index'])->name('dropbox.index');
    Route::post('/upload', [DropboxController::class, 'upload'])->name('dropbox.upload');
    Route::post('/download', [DropboxController::class, 'download'])->name('dropbox.download');
    Route::delete('/delete', [DropboxController::class, 'delete'])->name('dropbox.delete');
    Route::post('/create-folder', [DropboxController::class, 'createFolder'])->name('dropbox.create-folder');
    Route::post('/share', [DropboxController::class, 'getShareableLink'])->name('dropbox.share');
});

