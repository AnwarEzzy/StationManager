<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PompisteController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
Route::get('/pompistes', [PompisteController::class, 'index']);
Route::get('/pompistes/{cin}', [PompisteController::class, 'show']);
Route::post('/pompistes', [PompisteController::class, 'store']);
Route::put('/pompistes/{cin}', [PompisteController::class, 'update']);
Route::delete('/pompistes/{cin}', [PompisteController::class, 'destroy']);



