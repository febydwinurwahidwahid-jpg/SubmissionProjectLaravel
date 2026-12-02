
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MatakuliahController;


// =========================
// ROUTE JURUSAN
// =========================

Route::get('/jurusan', [JurusanController::class, 'index'])
    ->name('jurusan.index');

Route::get('/jurusan/create', [JurusanController::class, 'create'])
    ->name('jurusan.create');

Route::post('/jurusan', [JurusanController::class, 'store'])
    ->name('jurusan.store');

Route::get('/jurusan/{id}/edit', [JurusanController::class, 'edit'])
    ->name('jurusan.edit');

Route::put('/jurusan/{id}', [JurusanController::class, 'update'])
    ->name('jurusan.update');


// =========================
// ROUTE MATA KULIAH
// =========================

Route::get('/matakuliah', [MatakuliahController::class, 'index'])
    ->name('matakuliah.index');

Route::get('/matakuliah/create', [MatakuliahController::class, 'create'])
    ->name('matakuliah.create');

Route::post('/matakuliah', [MatakuliahController::class, 'store'])
    ->name('matakuliah.store');

Route::get('/matakuliah/{id}/edit', [MatakuliahController::class, 'edit'])
    ->name('matakuliah.edit');

Route::put('/matakuliah/{id}', [MatakuliahController::class, 'update'])
    ->name('matakuliah.update');

Route::get('/matakuliah/{id}', [MatakuliahController::class, 'show'])
    ->name('matakuliah.show');


// ROUTE BARANG LAMA TETAP DIPERTAHANKAN
