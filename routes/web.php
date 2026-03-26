<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'carros', 'middleware' => 'auth'], function () {
    Route::get('/', [App\Http\Controllers\CarroController::class, 'index'])->name('carros');
    Route::get('/create', [App\Http\Controllers\CarroController::class, 'create'])->name('carros.create');
    Route::post('/store', [App\Http\Controllers\CarroController::class, 'store'])->name('carros.store');
    Route::get('/edit/{id}', [App\Http\Controllers\CarroController::class, 'edit'])->name('carros.edit');
    Route::post('/update/{id}', [App\Http\Controllers\CarroController::class, 'update'])->name('carros.update');
    Route::get('/delete/{id}', [App\Http\Controllers\CarroController::class, 'destroy'])->name('carros.destroy');
});