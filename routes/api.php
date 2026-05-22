<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerlesController;


// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::get('/berlesek', [BerlesController::class, 'getBerlesek']);
Route::get('/berlesek/{id}', [BerlesController::class, 'getBerlesekById']);
Route::post('/berlesek', [BerlesController::class, 'addBerles']);
Route::delete('/berlesek/{id}', [BerlesController::class, 'deleteBerles']);
