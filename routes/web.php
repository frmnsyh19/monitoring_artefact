<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/schedule', function () {
    return view('schedule');
});

Route::get('/matrix', function () {
    return view('matrix');
});
