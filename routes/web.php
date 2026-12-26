<?php

use App\Http\Controllers\SalesController;
use Illuminate\Support\Facades\Route;

Route::controller(SalesController::class)->group(function () {
    Route::get('/', 'dashboard');
    Route::post('/customers', 'customer');
    Route::post('/catalog', 'vehicle');
    Route::post('/sales', 'sale');
});
