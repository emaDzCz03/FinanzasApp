<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\TransaccionController;
use App\Http\Controllers\PresupuestoController;
use App\Http\Controllers\MetaAhorroController;
use App\Http\Controllers\AbonoMetaController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\DashboardController;

Route::redirect('/', '/login');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    Route::resource('metas', MetaAhorroController::class);

    Route::post('metas/{meta}/abonos', [AbonoMetaController::class, 'store'])->name('metas.abonos.store');
    Route::delete('metas/{meta}/abonos/{abono}', [AbonoMetaController::class, 'destroy'])->name('metas.abonos.destroy');


    Route::get('reportes', [ReporteController::class, 'index'])->name('reportes.index');

});

require __DIR__ . '/auth.php';

Route::middleware('auth')->group(function () {
    Route::resource('categorias', CategoriaController::class)->except('show');

    Route::resource('transacciones', TransaccionController::class)
        ->parameters(['transacciones' => 'transaccion'])
        ->except(['show', 'create']);



    Route::resource('presupuestos', PresupuestoController::class)->except('show');
});


