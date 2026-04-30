<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReciboController;
use App\Http\Controllers\RemesaController;
use App\Http\Controllers\ExtractoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AcreedorController;

Route::get('/', [RemesaController::class, 'index'])->middleware('auth.custom')->name('home');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth.custom')->group(function () {
    Route::get('/account/edit', [AuthController::class, 'showEditForm'])->name('account.edit.form');
    Route::put('/account/edit', [AuthController::class, 'edit'])->name('account.edit');
    Route::get('/clientes/importar', function () {
        return view('clientes.importar');
    })->name('clientes.importar.vista');

    Route::post('/clientes/importar', [ClienteController::class, 'importar'])->name('clientes.importar');
    Route::match(['post','patch'], '/clientes/{cliente}/inline', [ClienteController::class, 'updateInline'])->name('clientes.inline.update');

    Route::resource('clientes', ClienteController::class)->except(['show']);

    // ── Recibos: edición inline, estado, volver a solicitar, dentro de remesa ──
    Route::patch('/recibos/{recibo}/estado', [ReciboController::class, 'actualizarEstado'])->name('recibos.estado.update');
    Route::match(['post','patch'], '/recibos/{recibo}/inline', [ReciboController::class, 'updateEnRemesa'])->name('recibos.inline.update');
    Route::post('/recibos/{recibo}/volver-a-solicitar', [ReciboController::class, 'volverASolicitar'])->name('recibos.volverASolicitar');
    Route::delete('/recibos/{recibo}/destroy-en-remesa', [ReciboController::class, 'destroyEnRemesa'])->name('recibos.destroyEnRemesa');
    Route::post('/remesas/{remesa}/recibos', [ReciboController::class, 'storeEnRemesa'])->name('recibos.storeEnRemesa');
    Route::post('/remesas/{remesa}/recibos/importar', [ReciboController::class, 'importarEnRemesa'])->name('recibos.importarEnRemesa');
    Route::get('/recibos/{recibo}/{estado}', [ReciboController::class, 'estado'])->name('recibos.estado');
    Route::resource('recibos', ReciboController::class);

    // ── Importar extracto bancario CAMT ──
    Route::get('/extracto/importar', [ExtractoController::class, 'formulario'])->name('extracto.importar');
    Route::post('/extracto/importar', [ExtractoController::class, 'procesar'])->name('extracto.procesar');


    // ── Remesas ──
    // crearVacia acepta GET (por compatibilidad con enlaces antiguos) y POST
    // (desde el modal "Crear remesa" con nombre + periodo).
    Route::match(['get', 'post'], '/remesas/crear-vacia', [RemesaController::class, 'crearVacia'])->name('remesas.crearVacia');
    Route::match(['put', 'patch'], '/remesas/{remesa}/datos', [RemesaController::class, 'actualizarDatos'])->name('remesas.actualizarDatos');
    Route::get('/remesas', [RemesaController::class, 'index'])->name('remesas.index');
    Route::get('/remesas/{id}/xml', [RemesaController::class, 'generarXml'])->name('remesas.descargar');
    Route::get('/remesas/{id}/descargar', [RemesaController::class, 'generarXml']);
    Route::get('/remesas/{remesa}/ver', [RemesaController::class, 'ver'])->name('remesas.ver');
    Route::post('/remesas/{remesa}/duplicar', [RemesaController::class, 'duplicar'])->name('remesas.duplicar');
    Route::post('/remesas/{remesa}/presentar', [RemesaController::class, 'presentar'])->name('remesas.presentar');
    Route::delete('/remesas/{remesa}/destroy', [RemesaController::class, 'destroyRemesa'])->name('remesas.destroy.custom');
    Route::resource('remesas', RemesaController::class)->except(['destroy']);

    // Datos del acreedor (solo admin/superadmin)
    Route::get('/acreedor', [AcreedorController::class, 'edit'])->name('acreedor.edit');
    Route::put('/acreedor', [AcreedorController::class, 'update'])->name('acreedor.update');

    // Gestión de usuarios (solo el usuario global/superadmin)
    Route::middleware('superadmin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });
});