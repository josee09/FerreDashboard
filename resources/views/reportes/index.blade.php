@extends('layouts.app')
@section('titulo', 'Reportes')

@section('contenido')

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:32px;">
  <div>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:26px; letter-spacing:-1px;">
      Reportes y <span style="color:var(--amber);">Exportaciones</span>
    </div>
    <div style="font-size:11px; color:var(--text-dim); margin-top:4px;">Genera y descarga reportes del sistema</div>
  </div>
</div>

{{-- STATS RÁPIDAS --}}
<div style="display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:32px;">
  <div class="panel" style="padding:20px;">
    <div style="font-size:10px; color:var(--text-dim); text-transform:uppercase; letter-spacing:1.5px; margin-bottom:8px;">Total Productos</div>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:26px; color:var(--amber);">{{ $totalProductos }}</div>
  </div>
  <div class="panel" style="padding:20px;">
    <div style="font-size:10px; color:var(--text-dim); text-transform:uppercase; letter-spacing:1.5px; margin-bottom:8px;">Ventas Hoy</div>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:26px; color:var(--green);">L {{ number_format($totalVentasHoy, 2) }}</div>
  </div>
  <div class="panel" style="padding:20px;">
    <div style="font-size:10px; color:var(--text-dim); text-transform:uppercase; letter-spacing:1.5px; margin-bottom:8px;">Ventas del Mes</div>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:26px;">L {{ number_format($totalVentasMes, 2) }}</div>
  </div>
  <div class="panel" style="padding:20px;">
    <div style="font-size:10px; color:var(--text-dim); text-transform:uppercase; letter-spacing:1.5px; margin-bottom:8px;">Productos Agotados</div>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:26px; color:var(--red);">{{ $productosAgotados }}</div>
  </div>
</div>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">

  {{-- EXPORTAR INVENTARIO --}}
  <div class="panel">
    <div class="panel-header">
      <div class="panel-title">📦 Inventario de Productos</div>
    </div>
    <div style="padding:20px; display:flex; flex-direction:column; gap:10px;">
      <p style="font-size:12px; color:var(--text-dim); margin-bottom:4px;">Exporta el inventario completo con stock y precios actuales.</p>
      <a href="{{ route('reportes.productos.excel') }}" class="btn btn-primary" style="justify-content:center;">
        ⬇ Descargar Excel (.xlsx)
      </a>
      <a href="{{ route('reportes.productos.pdf') }}" class="btn btn-ghost" style="justify-content:center;">
        ⬇ Descargar PDF
      </a>
    </div>
  </div>

  {{-- EXPORTAR VENTAS --}}
  <div class="panel">
    <div class="panel-header">
      <div class="panel-title">🧾 Historial de Ventas</div>
    </div>
    <div style="padding:20px;">
      <p style="font-size:12px; color:var(--text-dim); margin-bottom:16px;">Exporta las ventas del mes seleccionado.</p>
      <form method="GET" action="{{ route('reportes.ventas.excel') }}" style="display:flex; gap:8px; margin-bottom:10px;">
        <select name="mes" class="form-control">
          @foreach(range(1,12) as $m)
            <option value="{{ $m }}" {{ $m == now()->month ? 'selected' : '' }}>
              {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
            </option>
          @endforeach
        </select>
        <select name="anio" class="form-control" style="width:100px;">
          @foreach([now()->year, now()->year - 1] as $a)
            <option value="{{ $a }}">{{ $a }}</option>
          @endforeach
        </select>
        <button type="submit" class="btn btn-primary" style="white-space:nowrap;">⬇ Excel</button>
      </form>
      <form method="GET" action="{{ route('reportes.ventas.pdf') }}" style="display:flex; gap:8px;">
        <select name="mes" class="form-control">
          @foreach(range(1,12) as $m)
            <option value="{{ $m }}" {{ $m == now()->month ? 'selected' : '' }}>
              {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
            </option>
          @endforeach
        </select>
        <select name="anio" class="form-control" style="width:100px;">
          @foreach([now()->year, now()->year - 1] as $a)
            <option value="{{ $a }}">{{ $a }}</option>
          @endforeach
        </select>
        <button type="submit" class="btn btn-ghost" style="white-space:nowrap;">⬇ PDF</button>
      </form>
    </div>
  </div>

</div>

@endsection