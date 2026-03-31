<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LandingController;

Route::get('/landingpage', [LandingController::class, 'index']);

Route::get('/', function () {
    return view('welcome');
});
