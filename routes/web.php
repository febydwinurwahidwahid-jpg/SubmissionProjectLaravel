<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/halo', function () {
    return 'Halo, selamat datang di Laravel!';
});

Route::get('/waktu', function () {
    return 'Sekarang waktu belajar Laravel!';
});
Route::get('/profil/{nama}', function ($nama) {
    return 'Halo, ' . $nama;
});
Route::get('/kelas/{kode}/{nim}', function ($kode, $nim) {
    return 'Kelas: ' . $kode . '<br>NIM: ' . $nim;
});
Route::get('/artikel/{id}', function ($id) {
return 'Artikel ID: ' . $id;
})->whereNumber('id');
Route::get('/tentang', function () {
return view('tentang');
});
Route::get('/tentang', function () {
return view('tentang');
});

Route::get('/tentang', function () {
    return view('tentang');
});a