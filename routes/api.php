<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TtsController;

/*
|--------------------------------------------------------------------------
| API Routes - SIJapanese Educational Platform
|--------------------------------------------------------------------------
*/

Route::get('/ping', [TtsController::class, 'ping']);