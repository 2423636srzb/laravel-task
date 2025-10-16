<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/area-rug-cleaning', function () {
    return view('service');
})->name('rug.service');