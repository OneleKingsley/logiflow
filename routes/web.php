<?php

use App\Http\Controllers\CompanyRequestController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/track', [TrackingController::class, 'show'])->name('track');

Route::get('/request-access', [CompanyRequestController::class, 'create'])->name('request-access.create');
Route::post('/request-access', [CompanyRequestController::class, 'store'])->name('request-access.store');


require __DIR__.'/auth.php';