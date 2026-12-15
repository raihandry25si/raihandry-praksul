<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('praksul.index');
})->name('praksul.index');

Route::get('/pertemuan/{nomor}', function ($nomor) {
    $view = "praksul.pertemuan-{$nomor}";
    abort_unless(view()->exists($view), 404);
    return view($view);
})->name('praksul.pertemuan');
