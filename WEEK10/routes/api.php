<?php

use App\Http\Controllers\Api\ProgramController;
use Illuminate\Support\Facades\Route;

Route::apiResource('programs', ProgramController::class);