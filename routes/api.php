<?php

use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\HoldController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


//GET /slots/availability
//POST /slots/{id}/hold
//POST /holds/{id}/confirm
//DELETE /holds/{id}


Route::prefix('slots')->group(function () {
    Route::get('availability', [AvailabilityController::class, 'allSlots']);
    Route::post('{id}/hold', [HoldController::class, 'createHold']);
});

Route::prefix('holds')->group(function () {
    Route::post('{id}/confirm', [HoldController::class, 'confirmHold']);
    Route::delete('{id}', [HoldController::class, 'cancelledHold']);
});
