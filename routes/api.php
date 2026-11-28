<?php

use App\Http\Controllers\Api\RakController;
use Illuminate\Support\Facades\Route;

Route::apiResource('raks', RakController::class);