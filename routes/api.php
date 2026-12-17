<?php

use App\Http\Controllers\Api\CatalogController;
use Illuminate\Support\Facades\Route;

Route::controller(CatalogController::class)->middleware('throttle:60,1')->group(function () {
    Route::get('/umkm', 'umkm');
});
