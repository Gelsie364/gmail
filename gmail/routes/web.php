<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\UtilisateurController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//---------------Pour AuthController---------------------------------------------------------------------------------

Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'doLogin'])->name('doLogin');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth.session')->group(function () {
    Route::get('/change-password', [AuthController::class, 'showChangePasswordForm'])->name('changePasswordForm');
    Route::post('/change-password', [AuthController::class, 'changePassword'])->name('changePassword');
});

// Mot de passe oublié
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('forgotPasswordForm');
Route::post('/forgot-password', [AuthController::class, 'sendResetPassword'])->name('forgotPassword');
// Réinitialisation du mot de passe
Route::get('/reset-password', [AuthController::class, 'showResetPasswordForm'])->name('resetPasswordForm');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('resetPassword');

//-------------------------------------------------------------------------------------------------------------------------

Route::resource('messages', MessageController::class);
Route::resource('utilisateurs', UtilisateurController::class);
