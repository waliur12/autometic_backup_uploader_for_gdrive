<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleDriveController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// from z.ai

// Route::post('/api/google-drive/backup', [GoogleDriveController::class, 'backupFile']);
// Route::post('/api/google-drive/resume/{uploadId}', [GoogleDriveController::class, 'resumeUpload']);
// Route::post('/api/google-drive/download', [GoogleDriveController::class, 'downloadFile']);

Route::post('/api/google-drive/backup', [GoogleDriveController::class, 'backupFile']);
Route::post('/api/google-drive/download', [GoogleDriveController::class, 'downloadDecrypted']); // if you prefer API download endpoint
