<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChargementController;
use App\Http\Controllers\VoitureController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/chargements', [ChargementController::class, 'index'])->name('chargements.index');
Route::get('/chargements/create', [ChargementController::class, 'create'])->name('chargements.create');
Route::get('/chargements/edit/{id}', [ChargementController::class, 'edit'])->name('chargements.edit');
Route::get('/chargements/{id}', [ChargementController::class, 'show'])->name('chargements.show');
Route::post('/chargements', [ChargementController::class, 'store'])->name('chargements.store');
Route::delete('/chargements/{id}', [ChargementController::class, 'destroy'])->name('chargements.destroy');
Route::put('/chargements/{id}', [ChargementController::class, 'update'])->name('chargements.update');

Route::get('/voitures', [VoitureController::class, 'index'])->name('voitures.index');
Route::get('/voitures/create', [VoitureController::class, 'create'])->name('voitures.create');
Route::post('/voitures', [VoitureController::class, 'store'])->name('voitures.store');
Route::get('/voitures/{immatriculation}', [VoitureController::class, 'show'])->name('voitures.show');
Route::get('/voitures/edit/{immatriculation}', [VoitureController::class, 'edit'])->name('voitures.edit');
Route::put('/voitures/{immatriculation}', [VoitureController::class, 'update'])->name('voitures.update');
Route::delete('/voitures/{immatriculation}',[VoitureController::class,'destroy'])->name('voitures.destroy');
