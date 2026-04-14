<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\AbonoController;
use App\Http\Controllers\StockController;


        Route::get('/', function () {
        return redirect()->route('dashboard');
        });

        Route::middleware(['auth'])->group(function () {
                
        Route::get('/stock/historial', [StockController::class, 'index'])->name('stock.historial');        
        
        Route::post('/ventas/{venta}/abonos', [AbonoController::class, 'store'])->name('abonos.store');
        Route::get('/ventas/{venta}/abonos',[AbonoController::class, 'historial'])->name('abonos.historial');

        // Perfil
        Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil.index');
        Route::put('/perfil/info', [PerfilController::class, 'actualizarInfo'])->name('perfil.info');
        Route::put('/perfil/password', [PerfilController::class, 'actualizarPassword'])->name('perfil.password');

        // Dashboard principal
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Inventario
         Route::get('/inventario', [InventarioController::class, 'index'])->name('inventario.index');

        // Ventas
        Route::get('/ventas',  [VentaController::class, 'index'])->name('ventas.index');
        Route::post('/ventas', [VentaController::class, 'store'])->name('ventas.store');
        Route::patch('/ventas/{venta}/pagado', [VentaController::class, 'marcarPagado'])->name('ventas.pagado');

        // Rutas solo admin
        Route::middleware(['solo.admin'])->group(function () {
        Route::get('/productos/create',          [ProductoController::class, 'create'])->name('productos.create');
        Route::post('/productos',                [ProductoController::class, 'store'])->name('productos.store');
        Route::get('/productos/{producto}/edit', [ProductoController::class, 'edit'])->name('productos.edit');
        Route::put('/productos/{producto}',      [ProductoController::class, 'update'])->name('productos.update');
        Route::delete('/productos/{producto}',   [ProductoController::class, 'destroy'])->name('productos.destroy');

        // Reportes
        Route::get('/reportes',                 [ReporteController::class, 'index'])->name('reportes.index');
        Route::get('/reportes/productos/excel', [ReporteController::class, 'exportarProductosExcel'])->name('reportes.productos.excel');
        Route::get('/reportes/ventas/excel',    [ReporteController::class, 'exportarVentasExcel'])->name('reportes.ventas.excel');
        Route::get('/reportes/productos/pdf',   [ReporteController::class, 'exportarProductosPdf'])->name('reportes.productos.pdf');
        Route::get('/reportes/ventas/pdf',      [ReporteController::class, 'exportarVentasPdf'])->name('reportes.ventas.pdf');

        // Gestión de usuarios
        Route::get('/usuarios',                    [UsuarioController::class, 'index'])->name('usuarios.index');
        Route::get('/usuarios/create',             [UsuarioController::class, 'create'])->name('usuarios.create');
        Route::post('/usuarios',                   [UsuarioController::class, 'store'])->name('usuarios.store');
        Route::get('/usuarios/{usuario}/edit',     [UsuarioController::class, 'edit'])->name('usuarios.edit');
        Route::put('/usuarios/{usuario}',          [UsuarioController::class, 'update'])->name('usuarios.update');
        Route::patch('/usuarios/{usuario}/toggle', [UsuarioController::class, 'toggleActivo'])->name('usuarios.toggle');
        });

        });
        require __DIR__.'/auth.php';