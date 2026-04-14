<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\VentaDetalle;
use App\Models\Producto;
use App\Models\StockMovimiento;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    public function index(Request $request)
    {
        // CONTADO
        $queryContado = Venta::with('detalles.producto')->where('tipo', 'contado');

        if ($request->filled('fecha_desde')) {
            $queryContado->whereDate('created_at', '>=', $request->fecha_desde);
        }
        if ($request->filled('fecha_hasta')) {
            $queryContado->whereDate('created_at', '<=', $request->fecha_hasta);
        }
        if ($request->filled('buscar_contado')) {
            $queryContado->whereHas('detalles.producto', function($q) use ($request) {
                $q->where('nombre', 'like', '%' . $request->buscar_contado . '%');
            });
        }

        $ventasContado = $queryContado->latest()->paginate(15, ['*'], 'contado');

        // CRÉDITO
        $queryCredito = Venta::with('detalles.producto')->where('tipo', 'credito');

        if ($request->filled('fecha_desde_c')) {
            $queryCredito->whereDate('created_at', '>=', $request->fecha_desde_c);
        }
        if ($request->filled('fecha_hasta_c')) {
            $queryCredito->whereDate('created_at', '<=', $request->fecha_hasta_c);
        }
        if ($request->filled('buscar_credito')) {
            $buscar = $request->buscar_credito;
            $queryCredito->where(function($q) use ($buscar) {
                $q->where('cliente_nombre', 'like', '%' . $buscar . '%')
                  ->orWhere('cliente_telefono', 'like', '%' . $buscar . '%')
                  ->orWhereHas('detalles.producto', function($q2) use ($buscar) {
                      $q2->where('nombre', 'like', '%' . $buscar . '%');
                  });
            });
        }
        if ($request->filled('estado_pago')) {
            $queryCredito->where('estado_pago', $request->estado_pago);
        }

        $ventasCredito    = $queryCredito->latest()->paginate(15, ['*'], 'credito');
        $totalPendiente   = Venta::where('tipo', 'credito')->where('estado_pago', 'pendiente')->sum('saldo_pendiente');
        $creditosVencidos = Venta::where('tipo', 'credito')->where('estado_pago', 'pendiente')
                                 ->where('fecha_limite_pago', '<', now()->toDateString())->count();

        return view('ventas.index', compact(
            'ventasContado',
            'ventasCredito',
            'totalPendiente',
            'creditosVencidos'
        ));
    }

    public function store(Request $request)
    {
        $rules = [
            'tipo'                => 'required|in:contado,credito',
            'items'               => 'required|array|min:1',
            'items.*.producto_id' => 'required|exists:productos,id',
            'items.*.cantidad'    => 'required|integer|min:1',
        ];

        if ($request->tipo === 'credito') {
            $rules['cliente_nombre']    = 'required|string|regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/|min:3|max:100';
            $rules['cliente_telefono']  = 'required|regex:/^[0-9\-\+\s]+$/|min:8|max:15';
            $rules['fecha_limite_pago'] = 'required|date|after:today';
            $rules['abono_inicial']     = 'nullable|numeric|min:0';
        }

        $mensajes = [
            'items.required'               => 'Agrega al menos un producto.',
            'items.*.producto_id.required' => 'Selecciona un producto.',
            'items.*.cantidad.min'         => 'La cantidad mínima es 1.',
            'cliente_nombre.required'      => 'El nombre del cliente es obligatorio.',
            'cliente_nombre.regex'         => 'El nombre solo puede contener letras y espacios.',
            'cliente_nombre.min'           => 'El nombre debe tener al menos 3 caracteres.',
            'cliente_telefono.required'    => 'El teléfono es obligatorio.',
            'cliente_telefono.regex'       => 'El teléfono solo puede contener números y guiones.',
            'cliente_telefono.min'         => 'El teléfono debe tener al menos 8 dígitos.',
            'fecha_limite_pago.required'   => 'La fecha límite es obligatoria.',
            'fecha_limite_pago.after'      => 'La fecha límite debe ser posterior a hoy.',
        ];

        $request->validate($rules, $mensajes);

        // Agrupar cantidades por producto para validar stock
        $cantidadesPorProducto = [];
        foreach ($request->items as $item) {
            $id = $item['producto_id'];
            $cantidadesPorProducto[$id] = ($cantidadesPorProducto[$id] ?? 0) + $item['cantidad'];
        }

        foreach ($cantidadesPorProducto as $id => $cantidadTotal) {
            $producto = Producto::findOrFail($id);
            if ($cantidadTotal > $producto->stock) {
                return redirect()->route('dashboard')
                    ->with('error', "Stock insuficiente para '{$producto->nombre}'. Pedido: {$cantidadTotal} uds, disponible: {$producto->stock} uds.");
            }
        }

        // Calcular total
        $total = 0;
        foreach ($request->items as $item) {
            $producto = Producto::findOrFail($item['producto_id']);
            $total += $producto->precio * $item['cantidad'];
        }

        $abonoInicial   = $request->tipo === 'credito' ? ($request->abono_inicial ?? 0) : $total;
        $saldoPendiente = $request->tipo === 'credito' ? $total - $abonoInicial : 0;

        // Crear la venta
        $venta = Venta::create([
            'total'             => $total,
            'usuario'           => auth()->user()->name,
            'tipo'              => $request->tipo,
            'cliente_nombre'    => $request->cliente_nombre,
            'cliente_telefono'  => $request->cliente_telefono,
            'abono_inicial'     => $abonoInicial,
            'saldo_pendiente'   => $saldoPendiente,
            'fecha_limite_pago' => $request->fecha_limite_pago,
            'estado_pago'       => $saldoPendiente <= 0 ? 'pagado' : 'pendiente',
        ]);

        // Crear detalles, descontar stock y registrar movimiento
        foreach ($request->items as $item) {
            $producto      = Producto::findOrFail($item['producto_id']);
            $stockAnterior = $producto->stock;

            VentaDetalle::create([
                'venta_id'        => $venta->id,
                'producto_id'     => $producto->id,
                'cantidad'        => $item['cantidad'],
                'precio_unitario' => $producto->precio,
                'subtotal'        => $producto->precio * $item['cantidad'],
            ]);

            $producto->decrement('stock', $item['cantidad']);

            StockMovimiento::create([
                'producto_id'       => $producto->id,
                'cantidad_anterior' => $stockAnterior,
                'cantidad_nueva'    => $producto->fresh()->stock,
                'diferencia'        => -$item['cantidad'],
                'tipo'              => 'venta',
                'motivo'            => "Venta #{$venta->id}",
                'usuario'           => auth()->user()->name,
            ]);
        }

        $msg = $request->tipo === 'credito'
            ? "Venta a crédito registrada para {$request->cliente_nombre}. Total: L " . number_format($total, 2)
            : "Venta registrada: L " . number_format($total, 2);

        return redirect()->route('dashboard')->with('success', $msg);
    }

    public function marcarPagado(Venta $venta)
    {
        $venta->update(['estado_pago' => 'pagado', 'saldo_pendiente' => 0]);
        return redirect()->route('ventas.index')
                         ->with('success', "Crédito de {$venta->cliente_nombre} marcado como pagado.");
    }
}