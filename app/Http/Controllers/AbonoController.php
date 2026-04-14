<?php

namespace App\Http\Controllers;

use App\Models\Abono;
use App\Models\Venta;
use Illuminate\Http\Request;

class AbonoController extends Controller
{
    public function store(Request $request, Venta $venta)
    {
        $request->validate([
            'monto' => 'required|numeric|min:1|max:' . $venta->saldo_pendiente,
            'nota'  => 'nullable|string|max:255',
        ], [
            'monto.required' => 'El monto del abono es obligatorio.',
            'monto.numeric'  => 'El monto debe ser un número.',
            'monto.min'      => 'El monto mínimo es L 1.00.',
            'monto.max'      => "El monto no puede superar el saldo pendiente de L {$venta->saldo_pendiente}.",
        ]);

        // Registrar el abono
        Abono::create([
            'venta_id' => $venta->id,
            'monto'    => $request->monto,
            'usuario'  => auth()->user()->name,
            'nota'     => $request->nota,
        ]);

        // Actualizar saldo pendiente
        $nuevoSaldo = $venta->saldo_pendiente - $request->monto;

        $venta->update([
            'saldo_pendiente' => $nuevoSaldo,
            'estado_pago'     => $nuevoSaldo <= 0 ? 'pagado' : 'pendiente',
        ]);

        $msg = $nuevoSaldo <= 0
            ? "Crédito de {$venta->cliente_nombre} pagado completamente. ✓"
            : "Abono de L " . number_format($request->monto, 2) . " registrado. Saldo restante: L " . number_format($nuevoSaldo, 2);

        return redirect()->route('ventas.index')
                         ->with('success', $msg);
    }

    public function historial(Venta $venta)
    {
        $abonos = $venta->abonos()->latest()->get();
        return view('ventas.abonos', compact('venta', 'abonos'));
    }
}