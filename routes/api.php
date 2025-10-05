<?php

use App\Http\Controllers\ScheduleApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::get('/schedule/data', [ScheduleApiController::class, 'getData'])->name('schedule.data');
