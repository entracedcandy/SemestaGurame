<?php

use Illuminate\Support\Facades\Route;

// LOGIN menjadi halaman utama
Route::get('/', function () {
    return view('login');
});

// Halaman login tetap tersedia
Route::get('/login', function () {
    return view('login');
});

// PROSES LOGIN TANPA DATABASE
Route::post('/login-check', function () {
    $u = request()->username;
    $p = request()->password;

    if ($u === 'admin' && $p === '123') {
        return redirect('/monitoring');
    }

    return redirect('/login');
});

// HALAMAN MONITORING
Route::get('/monitoring', function () {
    return view('monitoring');
});

// HALAMAN HOMEPAGE (dibuka melalui /home)
Route::get('/home', function () {
    return view('index');
});
