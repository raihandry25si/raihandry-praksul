<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/pertemuan/14', function () {
    return view('pertemuan-14');
});
