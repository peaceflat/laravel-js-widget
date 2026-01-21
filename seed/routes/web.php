<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WidgetController;

Route::get('/', function () {
    return redirect('/demo');
});

Route::get('/demo', [WidgetController::class, 'demo']);
Route::get('/api/products', [WidgetController::class, 'search']);
