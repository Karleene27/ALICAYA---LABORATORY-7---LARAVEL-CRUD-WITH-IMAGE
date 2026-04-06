<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/test-view', function () {
    return view('products.index');
});

Route::resource('products', ProductController::class);
