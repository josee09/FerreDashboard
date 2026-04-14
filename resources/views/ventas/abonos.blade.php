@extends('layouts.app')
@section('titulo', 'Historial de Abonos')

@section('contenido')

<div style="margin-bottom:32px;">
  <a href="{{ route('ventas.index') }}" style="font-size:11px; color:var(--text-dim); text-decoration:none;">← Volver a ventas</a>
  <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:26px; letter-spacing:-1px; margin-top:8px;">
    Abonos — <span style="color:var(--amber);">{{ $venta->cliente_nombre }}</span>
  </div>
  <div style="font-size:11px; color:var(--text-dim); margin-top:4px;">{{ $venta->cliente_telefono }}</div>
</div>

{{-- RESUMEN DEL CRÉDITO --}}
<div style="display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:28px;">
  <div class="panel" style="padding:18px;">
    <div style="font-size:10px; color:var(--text-dim); text-transform:uppercase; letter-spacing:1.5px; margin-bottom:8px;">Total Venta</div>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:22px;">L {{ number_format($venta->total, 2) }}</div>
  </div>
  <div class="panel" style="padding:18px;">
    <div style="font-size:10px; color:var(--text-dim); text-transform:uppercase; letter-spacing:1.5px; margin-bottom:8px;">Abono Inicial</div>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:22px; color:var(--green);">L {{ number_format($venta->abono_inicial, 2) }}</div>
  </div>
  <div class="panel" style="padding:18px;">
    <div style="font-size:10px; color:var(--text-dim); text-transform:uppercase; letter-spacing:1.5px; margin-bottom:8px;">Total Abonado</div>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:22px; color:var(--green);">
      L {{ number_format($venta->abono_inicial + $abonos->sum('monto'), 2) }}
    </div>
  </div>
  <div class="panel" style="padding:18px;">
    <div style="font-size:10px; color:var(--text-dim); text-transform:uppercase; letter-spacing:1.5px; margin-bottom:8px;">Saldo Pendiente</div>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:22px; color:{{ $venta->saldo_pendiente > 0 ? 'var(--amber)' : 'var(--green)' }};">
      L {{ number_format($venta->saldo_pendiente, 2) }}
    </div>
  </div>
</div>

{{-- PRODUCTOS DE LA VENTA --}}
<div class="panel" style="margin-bottom:20px;">
  <div class="panel-header">
    <div class="panel-title">Productos</div>
    <span style="font-size:11px; color:var(--text-dim);">Venta #{{ $venta->id }} · {{ $venta->created_at->format('d/m/Y H:i') }}</span>
  </div>
  <div style="padding:16px 20px;">
    @foreach($venta->detalles as $d)
      <div style="display:flex; justify-content:space-between; padding:8px 0; border-bottom:1px solid var(--border); font-size:12px;">
        <span>{{ $d->producto->nombre }} <span style="color:var(--text-dim);">x{{ $d->cantidad }}</span></span>
        <span style="color:var(--amber);">L {{ number_format($d->subtotal, 2) }}</span>
      </div>
    @endforeach
  </div>
</div>

{{-- HISTORIAL DE ABONOS --}}
<div class="panel">
  <div class="panel-header">
    <div class="panel-title">Historial de Abonos</div>
    @if($venta->estado_pago === 'pendiente')
      <button onclick="document.getElementById('modal-abono').style.display='flex'"
        class="btn btn-primary" style="padding:6px 12px; font-size:11px;">
        + Nuevo Abono
      </button>
    @else
      <span style="background:rgba(34,197,94,0.1); color:var(--green); padding:4px 10px; border-radius:6px; font-size:10px;">✓ PAGADO</span>
    @endif
  </div>
  <div style="overflow-x:auto;">
    <table style="width:100%; border-collapse:collapse;">
      <thead>
        <tr>
          @foreach(['#', 'Monto', 'Nota', 'Registrado por', 'Fecha'] as $h)
            <th style="padding:10px 16px; text-align:left; font-size:9px; text-transform:uppercase; letter-spacing:1.5px; color:var(--text-dim); border-bottom:1px solid var(--border);">{{ $h }}</th>
          @endforeach
        </tr>
      </thead>
      <tbody>
        @forelse($abonos as $a)
          <tr style="border-bottom:1px solid rgba(46,44,38,0.5);">
            <td style="padding:12px 16px; font-size:10px; color:var(--text-dim);">{{ $a->id }}</td>
            <td style="padding:12px 16px; font-family:'Syne',sans-serif; font-weight:700; color:var(--green);">L {{ number_format($a->monto, 2) }}</td>
            <td style="padding:12px 16px; font-size:11px; color:var(--text-dim);">{{ $a->nota ?? '—' }}</td>
            <td style="padding:12px 16px; font-size:11px; color:var(--text-dim);">{{ $a->usuario }}</td>
            <td style="padding:12px 16px; font-size:11px; color:var(--text-dim);">{{ $a->created_at->format('d/m/Y H:i') }}</td>
          </tr>
        @empty
          <tr><td colspan="5" style="padding:32px; text-align:center; color:var(--text-dim);">Sin abonos registrados aún.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- MODAL ABONO --}}
<div id="modal-abono" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.7); z-index:999; align-items:center; justify-content:center;">
  <div style="background:var(--surface); border:1px solid var(--border); border-radius:12px; padding:28px; width:100%; max-width:400px; margin:20px;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
      <div style="font-family:'Syne',sans-serif; font-weight:700; font-size:16px;">Registrar Abono</div>
      <button onclick="document.getElementById('modal-abono').style.display='none'"
        style="background:none; border:none; cursor:pointer; color:var(--text-dim); font-size:20px;">✕</button>
    </div>
    <div style="font-size:12px; color:var(--text-dim); margin-bottom:8px;">Cliente: {{ $venta->cliente_nombre }}</div>
    <div style="font-family:'Syne',sans-serif; font-weight:700; font-size:18px; color:var(--amber); margin-bottom:20px;">
      Saldo pendiente: L {{ number_format($venta->saldo_pendiente, 2) }}
    </div>
    <form method="POST" action="{{ route('abonos.store', $venta) }}">
      @csrf
      <div class="form-group">
        <label class="form-label">Monto del abono (L)</label>
        <input type="number" name="monto" class="form-control"
          min="1" max="{{ $venta->saldo_pendiente }}" step="0.01" placeholder="0.00" required>
      </div>
      <div class="form-group">
        <label class="form-label">Nota (opcional)</label>
        <input type="text" name="nota" class="form-control" placeholder="Ej: Pago en efectivo" maxlength="255">
      </div>
      <div style="display:flex; gap:10px; margin-top:8px;">
        <button type="submit" class="btn btn-primary" style="flex:1; justify-content:center;">Confirmar Abono</button>
        <button type="button" onclick="document.getElementById('modal-abono').style.display='none'" class="btn btn-ghost">Cancelar</button>
      </div>
    </form>
  </div>
</div>

@endsection