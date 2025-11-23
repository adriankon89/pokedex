<?php

use App\Http\Controllers\Api\BannedPokemonController;
use App\Http\Controllers\Api\PokemonInfoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::middleware(['auth:sanctum', 'verifyPokemonSecretKey', 'isAdmin'])->get('/user', function (Request $request) {
    Route::apiResource('banned-pokemons', BannedPokemonController::class);
});

Route::post('info', PokemonInfoController::class);