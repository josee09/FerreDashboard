<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class InventarioController extends Controller
{
    public function index(Request $request)
    {
        $query = Producto::query();

        if ($request->filled('buscar')) {
            $query->where('nombre', 'like', '%' . $request->buscar . '%')
                  ->orWhere('categoria', 'like', '%' . $request->buscar . '%');
        }

        if ($request->filled('categoria') && $request->categoria !== 'todos') {
            $query->where('categoria', $request->categoria);
        }

        if ($request->filled('stock') && $request->stock === 'bajo') {
            $query->where('stock', '<=', config('app.stock_minimo'));
        }

        $productos       = $query->latest()->get();
        $stockMinimo     = config('app.stock_minimo');
        $productosAlerta = Producto::where('stock', '<=', $stockMinimo)->orderBy('stock')->get();
        $totalProductos  = Producto::count();
        $agotados        = Producto::where('stock', 0)->count();
        $categorias      = Producto::select('categoria')->distinct()->pluck('categoria');

        return view('inventario', compact(
            'productos',
            'productosAlerta',
            'stockMinimo',
            'totalProductos',
            'agotados',
            'categorias'
        ));
    }
}