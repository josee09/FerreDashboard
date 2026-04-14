<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family: DejaVu Sans, sans-serif; font-size:11px; color:#1a1915; background:#fff; }
    .header { background:#1a1915; color:#fff; padding:16px 24px; margin-bottom:20px; }
    .header h1 { font-size:16px; font-weight:bold; margin-bottom:4px; }
    .header p { font-size:10px; color:#aaa; }
    table { width:100%; border-collapse:collapse; margin-bottom:24px; }
    th { background:#f59e0b; color:#000; padding:8px 10px; text-align:left; font-size:10px; text-transform:uppercase; letter-spacing:1px; }
    td { padding:8px 10px; border-bottom:1px solid #e5e7eb; font-size:11px; vertical-align:top; }
    .venta-inicio td { border-top:2px solid #f59e0b; }
    .venta-bg-alt { background:#f8f4e8; }
    .total-venta { font-weight:bold; color:#1a7a1a; }
    .badge-credito { background:#fff8e7; color:#d97706; font-size:9px; font-weight:bold; padding:2px 6px; border-radius:3px; }
    .total-row td { background:#fff8e7; font-weight:bold; font-size:12px; border-top:2px solid #f59e0b; }
    .footer { text-align:center; font-size:9px; color:#aaa; margin-top:20px; padding-top:12px; border-top:1px solid #e5e7eb; }
  </style>
</head>
<body>

<div class="header">
  <h1>FerreControl — Reporte de Ventas</h1>
  <p>{{ \Carbon\Carbon::createFromDate($anio, $mes, 1)->isoFormat('MMMM YYYY') }} · {{ $ventas->count() }} ventas · Total: L {{ number_format($ventas->sum('total'), 2) }}</p>
</div>

<table>
  <thead>
    <tr>
      <th>#</th>
      <th>Producto</th>
      <th>Cant.</th>
      <th>Precio Unit.</th>
      <th>Subtotal</th>
      <th>Usuario</th>
      <th>Fecha</th>
      <th>Total Venta</th>
    </tr>
  </thead>
  <tbody>
    @php $alterno = false; @endphp
    @foreach($ventas as $v)
      @php $alterno = !$alterno; @endphp
      @foreach($v->detalles as $i => $d)
        <tr class="{{ $i === 0 ? 'venta-inicio' : '' }} {{ $alterno ? 'venta-bg-alt' : '' }}">
          <td>{{ $i === 0 ? $v->id : '' }}</td>
          <td>{{ $d->producto->nombre }}</td>
          <td>{{ $d->cantidad }}</td>
          <td>L {{ number_format($d->precio_unitario, 2) }}</td>
          <td>L {{ number_format($d->subtotal, 2) }}</td>
          <td>
            @if($i === 0)
              {{ $v->usuario }}
              @if($v->tipo === 'credito')
                <br><span class="badge-credito">★ CRÉDITO</span>
                <br><small style="color:#d97706;">Cliente: {{ $v->cliente_nombre }}</small>
              @endif
            @endif
          </td>
          <td>{{ $i === 0 ? $v->created_at->format('d/m/Y H:i') : '' }}</td>
          <td class="total-venta">{{ $i === 0 ? 'L ' . number_format($v->total, 2) : '' }}</td>
        </tr>
      @endforeach
    @endforeach
    <tr class="total-row">
      <td colspan="7" style="text-align:right;">TOTAL DEL MES</td>
      <td>L {{ number_format($ventas->sum('total'), 2) }}</td>
    </tr>
  </tbody>
</table>

<div class="footer">
  FerreControl · Sistema de Inventario · Generado el {{ now()->format('d/m/Y H:i') }}
</div>

</body>
</html>