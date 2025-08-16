<?php

use App\Http\Controllers\AuthentificationControleur;
use App\Http\Controllers\MessageControleur;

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

Route::post('/inscription', [AuthentificationControleur::class, 'inscription']);
Route::post('/connexion', [AuthentificationControleur::class, 'connexion']);

Route::middleware('auth:sanctum')->group(function() {
    Route::post('/messages', [MessageControleur::class, 'envoyer']);
    Route::get('/messages/envoi', [MessageControleur::class, 'envoi']);
    Route::get('/messages/reception', [MessageControleur::class, 'reception']);

});




