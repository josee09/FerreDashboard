<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Http\Request;
use App\Models\StockMovimiento;

class ProductoController extends Controller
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

        // Filtro de stock bajo
        if ($request->filled('stock') && $request->stock === 'bajo') {
            $query->where('stock', '<=', config('app.stock_minimo'));
        }

        $productos      = $query->latest()->get();
        $totalProductos = Producto::count();
        $stockMinimo    = config('app.stock_minimo');
        $stockBajo      = Producto::where('stock', '<=', $stockMinimo)->count();
        $ventasHoy      = Venta::whereDate('created_at', today())->sum('total');
        $ventasMes      = Venta::whereMonth('created_at', now()->month)->sum('total');
        $ultimasVentas  = Venta::with('producto')->latest()->take(5)->get();
        $productosAlerta = Producto::where('stock', '<=', $stockMinimo)
                                   ->orderBy('stock')
                                   ->get();

        return view('inventario.index', compact(
            'productos',
            'totalProductos',
            'stockBajo',
            'ventasHoy',
            'ventasMes',
            'ultimasVentas',
            'productosAlerta',
            'stockMinimo'
        ));
    }

    public function create()
    {
        return view('productos.create');
    }

   public function store(Request $request)
{
    $request->validate([
        'nombre'      => 'required|string|max:255',
        'categoria'   => 'required|string',
        'precio'      => 'required|numeric|min:0',
        'stock'       => 'required|integer|min:0',
        'descripcion' => 'nullable|string',
    ]);

    $producto = Producto::create($request->all());

    // Registrar entrada inicial si tiene stock
    if ($producto->stock > 0) {
        \App\Models\StockMovimiento::create([
            'producto_id'       => $producto->id,
            'cantidad_anterior' => 0,
            'cantidad_nueva'    => $producto->stock,
            'diferencia'        => $producto->stock,
            'tipo'              => 'entrada',
            'motivo'            => 'Producto nuevo — stock inicial',
            'usuario'           => auth()->user()->name,
        ]);
    }

    return redirect()->route('inventario.index')
                     ->with('success', 'Producto agregado correctamente.');
}

    public function edit(Producto $producto)
    {
        return view('productos.edit', compact('producto'));
    }

   public function update(Request $request, Producto $producto)
{
    $request->validate([
        'nombre'     => 'required|string|max:255',
        'categoria'  => 'required|string',
        'precio'     => 'required|numeric|min:0',
        'stock'      => 'required|integer|min:0',
        'descripcion'=> 'nullable|string',
    ]);

    $stockAnterior = $producto->stock;
    $stockNuevo    = $request->stock;

    $producto->update($request->all());

    // Registrar movimiento si el stock cambió
    if ($stockAnterior !== $stockNuevo) {
        $diferencia = $stockNuevo - $stockAnterior;
        StockMovimiento::create([
            'producto_id'       => $producto->id,
            'cantidad_anterior' => $stockAnterior,
            'cantidad_nueva'    => $stockNuevo,
            'diferencia'        => $diferencia,
            'tipo'              => $diferencia > 0 ? 'entrada' : 'ajuste',
            'motivo'            => $diferencia > 0 ? 'Reposición de stock' : 'Ajuste manual',
            'usuario'           => auth()->user()->name,
        ]);
    }

    return redirect()->route('inventario.index')
                     ->with('success', 'Producto actualizado correctamente.');
}
}