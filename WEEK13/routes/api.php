<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProgramController;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:api')->name('api.')->group(function () {
	Route::get('auth/me', [AuthController::class, 'me']);
	Route::apiResource('programs', ProgramController::class);
});