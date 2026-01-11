<?php

use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('admin.dashboard');
});

Route::get('/form', function () {
    return view('admin.form');
});

Route::get('/table', function () {
    return view('admin.table');
});

Route::get('/new', function () {
    return view('admin.new');
});
