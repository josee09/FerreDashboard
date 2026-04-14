@extends('layouts.app')
@section('titulo', 'Movimientos de Stock')

@section('contenido')

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:32px;">
  <div>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:26px; letter-spacing:-1px;">
      Historial de <span style="color:var(--amber);">Stock</span>
    </div>
    <div style="font-size:11px; color:var(--text-dim); margin-top:4px;">
      Registro de todos los cambios de inventario
    </div>
  </div>
</div>

{{-- FILTROS --}}
<div class="panel" style="margin-bottom:20px; padding:16px 20px;">
  <form method="GET" action="{{ route('stock.historial') }}" style="display:flex; gap:8px; flex-wrap:wrap;">
    <select name="producto_id" class="form-control" style="width:200px;">
      <option value="">Todos los productos</option>
      @foreach($productos as $p)
        <option value="{{ $p->id }}" {{ request('producto_id') == $p->id ? 'selected' : '' }}>{{ $p->nombre }}</option>
      @endforeach
    </select>
    <select name="tipo" class="form-control" style="width:140px;">
      <option value="">Todos los tipos</option>
      <option value="venta"   {{ request('tipo') === 'venta'   ? 'selected' : '' }}>Venta</option>
      <option value="entrada" {{ request('tipo') === 'entrada' ? 'selected' : '' }}>Entrada</option>
      <option value="ajuste"  {{ request('tipo') === 'ajuste'  ? 'selected' : '' }}>Ajuste</option>
    </select>
    <input type="date" name="fecha_desde" value="{{ request('fecha_desde') }}" class="form-control" style="width:150px;">
    <input type="date" name="fecha_hasta" value="{{ request('fecha_hasta') }}" class="form-control" style="width:150px;">
    <button type="submit" class="btn btn-ghost" style="padding:8px 14px;">Filtrar</button>
    @if(request('producto_id') || request('tipo') || request('fecha_desde') || request('fecha_hasta'))
      <a href="{{ route('stock.historial') }}" class="btn btn-ghost" style="padding:8px 10px;">✕ Limpiar</a>
    @endif
  </form>
</div>

{{-- TABLA --}}
<div class="panel">
  <div style="overflow-x:auto;">
    <table style="width:100%; border-collapse:collapse;">
      <thead>
        <tr>
          @foreach(['#', 'Producto', 'Tipo', 'Antes', 'Después', 'Cambio', 'Motivo', 'Usuario', 'Fecha'] as $h)
            <th style="padding:10px 16px; text-align:left; font-size:9px; text-transform:uppercase; letter-spacing:1.5px; color:var(--text-dim); border-bottom:1px solid var(--border);">{{ $h }}</th>
          @endforeach
        </tr>
      </thead>
      <tbody>
        @forelse($movimientos as $m)
          <tr style="border-bottom:1px solid rgba(46,44,38,0.5);">
            <td style="padding:12px 16px; font-size:10px; color:var(--text-dim);">{{ $m->id }}</td>
            <td style="padding:12px 16px; font-size:12px; color:var(--text);">{{ $m->producto->nombre }}</td>
            <td style="padding:12px 16px;">
              @if($m->tipo === 'venta')
                <span style="background:rgba(96,165,250,0.1); color:var(--blue); padding:2px 8px; border-radius:4px; font-size:9px; text-transform:uppercase;">Venta</span>
              @elseif($m->tipo === 'entrada')
                <span style="background:rgba(34,197,94,0.1); color:var(--green); padding:2px 8px; border-radius:4px; font-size:9px; text-transform:uppercase;">Entrada</span>
              @else
                <span style="background:rgba(245,158,11,0.1); color:var(--amber); padding:2px 8px; border-radius:4px; font-size:9px; text-transform:uppercase;">Ajuste</span>
              @endif
            </td>
            <td style="padding:12px 16px; font-size:12px; color:var(--text-mid);">{{ $m->cantidad_anterior }}</td>
            <td style="padding:12px 16px; font-size:12px; color:var(--text-mid);">{{ $m->cantidad_nueva }}</td>
            <td style="padding:12px 16px; font-family:'Syne',sans-serif; font-weight:700; font-size:12px; color:{{ $m->diferencia > 0 ? 'var(--green)' : 'var(--red)' }};">
              {{ $m->diferencia > 0 ? '+' : '' }}{{ $m->diferencia }}
            </td>
            <td style="padding:12px 16px; font-size:11px; color:var(--text-dim);">{{ $m->motivo ?? '—' }}</td>
            <td style="padding:12px 16px; font-size:11px; color:var(--text-dim);">{{ $m->usuario }}</td>
            <td style="padding:12px 16px; font-size:11px; color:var(--text-dim);">{{ $m->created_at->format('d/m/Y H:i') }}</td>
          </tr>
        @empty
          <tr><td colspan="9" style="padding:40px; text-align:center; color:var(--text-dim);">Sin movimientos registrados.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($movimientos->hasPages())
    <div style="padding:16px 20px; border-top:1px solid var(--border);">{{ $movimientos->links() }}</div>
  @endif
</div>

@endsection
