<?php

use App\Http\Controllers\annonce\AnnonceController;
use App\Http\Controllers\auth\AuthController;
use App\Http\Controllers\marque\MarqueController;
use App\Http\Controllers\modele\ModeleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestDeploy;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/marque/list', [MarqueController::class, 'marqueList']);
Route::get('/modele/list', [ModeleController::class, 'modeleList']);

Route::get('/annonce/list', [AnnonceController::class, 'annonceList']);
Route::get('/annonce/location', [AnnonceController::class, 'annonceLocation']);
Route::get('/modeleCar/{id}', [ModeleController::class, 'modeleByCar']);
Route::get('/data', [TestDeploy::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {

Route::post('/annonce/add', [AnnonceController::class, 'store']);



});
