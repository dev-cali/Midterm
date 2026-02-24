<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FeatureController;

Route::get('/', function () {
    return redirect('/features');
});

Route::get('/features', [FeatureController::class, 'index']);