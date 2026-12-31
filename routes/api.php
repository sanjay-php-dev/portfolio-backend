<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/projects', [HomeController::class, 'projects']);

Route::get('/skills', [HomeController::class, 'skills']);

Route::get('/options', [HomeController::class, 'site_setting']);

Route::get('/experiences', [HomeController::class, 'experiences']);