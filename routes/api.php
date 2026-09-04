<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// Wajib import controller agar tidak error 'class not found'
use App\Http\Controllers\Backend\ApiPendidikanController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Tambahkan ini
Route::get('api_pendidikan', [ApiPendidikanController::class, 'getAll']);
Route::post('api_pendidikan', [ApiPendidikanController::class, 'createPen']);
Route::get('api_pendidikan/{id}', [ApiPendidikanController::class, 'getPen']);
Route::put('api_pendidikan/{id}', [ApiPendidikanController::class, 'updatePen']);
Route::delete('api_pendidikan/{id}', [ApiPendidikanController::class, 'deletePen']);