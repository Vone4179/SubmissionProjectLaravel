<?php

use App\Http\Controllers\SpkController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SpkController::class, 'dashboard'])->name('spk.dashboard');
Route::get('/ahp', [SpkController::class, 'ahpIndex'])->name('spk.ahp');
Route::post('/ahp', [SpkController::class, 'ahpUpdate'])->name('spk.ahp.update');

Route::post('/alternatif', [SpkController::class, 'alternatifStore'])->name('spk.alternatif.store');
Route::put('/alternatif/{alternatif}', [SpkController::class, 'alternatifUpdate'])->name('spk.alternatif.update');
Route::delete('/alternatif/{alternatif}', [SpkController::class, 'alternatifDestroy'])->name('spk.alternatif.destroy');