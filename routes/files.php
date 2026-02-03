<?php

use Illuminate\Support\Facades\Route;
use Whilesmart\Files\Http\Controllers\FileController;

Route::get('files', [FileController::class, 'index']);
Route::post('files', [FileController::class, 'store']);
Route::get('files/{file}', [FileController::class, 'show']);
Route::delete('files/{file}', [FileController::class, 'destroy']);
