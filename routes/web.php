<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/index', function () {
    return view('index');
});

Route::get('/about', function () {
    return view('about', ['name' => 'Al Himni']);
});

Route::get('/form', function () {
    return view('form');
});

Route::post('/hasil', function (Request $request) {
    return view('hasil', [
        'nama' => $request->nama,
        'umur' => $request->umur,
        'alamat' => $request->alamat,
    ]);
});

Route::get('/landingPage', function () {
    return view('landingPage');
});
