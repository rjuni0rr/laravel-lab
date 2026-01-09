<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;


Route::post('/incoming-message', [AuthController::class, 'incomingMessage'])->name('auth.incoming-message');
