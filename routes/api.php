<?php

use App\Http\Controllers\Api\PublicQueueController;
use Illuminate\Support\Facades\Route;

Route::prefix('public')->group(function () {
    Route::get('/locations', [PublicQueueController::class, 'locations'])
        ->middleware('throttle:60,1');
    Route::post('/locations/{location}/tickets', [PublicQueueController::class, 'createTicket'])
        ->middleware('throttle:5,1');
});
