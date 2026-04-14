<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Venta;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProductos  = Producto::count();
        $stockBajo       = Producto::where('stock', '<=', config('app.stock_minimo'))->count();
        $ventasHoy       = Venta::whereDate('created_at', today())->sum('total');
        $ventasMes       = Venta::whereMonth('created_at', now()->month)->sum('total');
        $ultimasVentas   = Venta::with('detalles.producto')->latest()->take(8)->get();
        $productos       = Producto::where('stock', '>', 0)->orderBy('nombre')->get();
        $productosJs     = $productos->map(function($p) {
            return ['id' => $p->id, 'nombre' => $p->nombre, 'precio' => $p->precio, 'stock' => $p->stock];
        })->values();

        // Créditos vencidos
        $creditosVencidos = Venta::with('detalles.producto')
            ->where('tipo', 'credito')
            ->where('estado_pago', 'pendiente')
            ->where('fecha_limite_pago', '<', now()->toDateString())
            ->orderBy('fecha_limite_pago')
            ->get();

        // Créditos por vencer en los próximos 3 días
        $creditosPorVencer = Venta::with('detalles.producto')
            ->where('tipo', 'credito')
            ->where('estado_pago', 'pendiente')
            ->whereBetween('fecha_limite_pago', [now()->toDateString(), now()->addDays(3)->toDateString()])
            ->orderBy('fecha_limite_pago')
            ->get();

        // Ventas por día de la semana actual para la gráfica
        $ventasSemana = [];
        for ($i = 6; $i >= 0; $i--) {
            $dia = now()->subDays($i);
            $ventasSemana[] = [
                'dia'   => $dia->isoFormat('ddd'),
                'total' => Venta::whereDate('created_at', $dia->toDateString())->sum('total'),
            ];
        }

        return view('dashboard', compact(
            'totalProductos',
            'stockBajo',
            'ventasHoy',
            'ventasMes',
            'ultimasVentas',
            'productos',
            'productosJs',
            'ventasSemana',
            'creditosVencidos',
            'creditosPorVencer'
        ));
    }
}