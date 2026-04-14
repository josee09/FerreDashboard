<?php

namespace App\Http\Controllers;

use App\Models\StockMovimiento;
use App\Models\Producto;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $query = StockMovimiento::with('producto');

        if ($request->filled('producto_id')) {
            $query->where('producto_id', $request->producto_id);
        }
        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }
        if ($request->filled('fecha_desde')) {
            $query->whereDate('created_at', '>=', $request->fecha_desde);
        }
        if ($request->filled('fecha_hasta')) {
            $query->whereDate('created_at', '<=', $request->fecha_hasta);
        }

        $movimientos = $query->latest()->paginate(20);
        $productos   = Producto::orderBy('nombre')->get();

        return view('stock.index', compact('movimientos', 'productos'));
    }
}