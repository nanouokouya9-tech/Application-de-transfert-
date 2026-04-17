<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FileController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
// Route pour envoyer le fichier depuis React
Route::post('/upload', [FileController::class, 'upload']);

// Route pour permettre le téléchargement via l'ID
Route::get('/files/download/{id}', [FileController::class, 'download']);
