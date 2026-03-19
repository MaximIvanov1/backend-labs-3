<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController; // Обов'язково імпортуйте контролер

Route::apiResource('books', BookController::class);
