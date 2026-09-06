<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group.
|
*/
Route::resource('products',ProductController::class);

// Authentication Routes
Route::prefix('auth')->group(function () {
Route::post('/register', [AuthController::class, 'register'])->name('auth.register');

Route::get('/verify', [AuthController::class, 'verifyEmailCode'])->name('auth.verify');

Route::get('/verifyResetCode', [AuthController::class, 'verifyResetCode'])->name('auth.verifyResetCode');

Route::get('/ConfirmLogin', [AuthController::class, 'Verify2FaCode'])->name('auth.ConfirmLogin');

Route::post('/ResendVerificationCode', [AuthController::class, 'ResendVerificationCode'])->middleware('check.verification.limit');

Route::post('/ForgotPassword', [AuthController::class, 'ForgotPassword'])->name('auth.ForgotPassword');
Route::post('/resetPassword', [AuthController::class, 'resetPassword'])->name('auth.resetPassword');



Route::post('/login', [AuthController::class, 'login'])->name('auth.login');

Route::middleware(['auth:sanctum'])->group(function () {


Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

Route::post('/refreshToken', [AuthController::class, 'refreshToken'])->name('auth.refreshToken');
Route::post('/resetPassword', [AuthController::class, 'resetPassword'])->name('auth.resetPassword');
});
});