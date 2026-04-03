<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QAController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/ask', [QAController::class, 'ask']);
