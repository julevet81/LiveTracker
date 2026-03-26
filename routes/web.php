<?php

use App\Http\Controllers\LocationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/location', [LocationController::class, 'index'])->name('location.index');
Route::post('/location/update', [LocationController::class, 'update'])->name('location.update');
