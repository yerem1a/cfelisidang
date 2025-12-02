<?php
use App\Http\Controllers\DiagnosaController;
use App\Http\Controllers\GejalaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('gejala.index');
});

Route::get('/gejala', [GejalaController::class, 'index'])->name('gejala.index');
Route::post('/gejala', [GejalaController::class, 'store'])->name('gejala.store');
Route::get('/gejala/{id}/edit', [GejalaController::class, 'edit'])->name('gejala.edit');
Route::put('/gejala/{id}', [GejalaController::class, 'update'])->name('gejala.update');
Route::delete('/gejala/{id}', [GejalaController::class, 'destroy'])->name('gejala.destroy');

Route::get('/diagnosa', [DiagnosaController::class, 'index'])->name('diagnosa.index');
Route::post('/diagnosa/hasil', [DiagnosaController::class, 'hasil'])->name('diagnosa.hasil');