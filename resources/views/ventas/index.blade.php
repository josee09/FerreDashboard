@extends('layouts.app')
@section('titulo', 'Ventas')

@section('contenido')

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:32px;">
  <div>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:26px; letter-spacing:-1px;">
      Historial de <span style="color:var(--amber);">Ventas</span>
    </div>
    <div style="font-size:11px; color:var(--text-dim); margin-top:4px;">
      Saldo pendiente en créditos: <span style="color:var(--amber); font-weight:700;">L {{ number_format($totalPendiente, 2) }}</span>
      @if($creditosVencidos > 0)
        · <span style="color:var(--red);">⚠️ {{ $creditosVencidos }} crédito(s) vencido(s)</span>
      @endif
    </div>
  </div>
  <a href="{{ route('dashboard') }}" class="btn btn-ghost">← Volver</a>
</div>

{{-- PESTAÑAS --}}
<div style="display:flex; border-bottom:1px solid var(--border); margin-bottom:24px;">
  <a href="#contado" onclick="showTab('contado')" id="tab-contado"
     style="padding:12px 20px; font-size:11px; text-decoration:none; text-transform:uppercase; letter-spacing:1px; border-bottom:2px solid var(--amber); color:var(--amber); cursor:pointer;">
    Contado
  </a>
  <a href="#credito" onclick="showTab('credito')" id="tab-credito"
     style="padding:12px 20px; font-size:11px; text-decoration:none; text-transform:uppercase; letter-spacing:1px; border-bottom:2px solid transparent; color:var(--text-dim); cursor:pointer;">
    Crédito
    @if($creditosVencidos > 0)
      <span style="background:var(--red); color:#fff; font-size:9px; font-weight:700; padding:1px 6px; border-radius:3px; margin-left:4px;">{{ $creditosVencidos }}</span>
    @endif
  </a>
</div>

{{-- PANEL CONTADO --}}
<div id="panel-contado">

  {{-- FILTROS CONTADO --}}
  <div class="panel" style="margin-bottom:16px; padding:16px 20px;">
    <form method="GET" action="{{ route('ventas.index') }}" style="display:flex; gap:8px; flex-wrap:wrap;">
      <input type="hidden" name="tab" value="contado">
      <input type="text" name="buscar_contado" value="{{ request('buscar_contado') }}"
        placeholder="Buscar producto..." class="form-control" style="width:200px;">
      <input type="date" name="fecha_desde" value="{{ request('fecha_desde') }}"
        class="form-control" style="width:150px;">
      <input type="date" name="fecha_hasta" value="{{ request('fecha_hasta') }}"
        class="form-control" style="width:150px;">
      <button type="submit" class="btn btn-ghost" style="padding:8px 14px;">Filtrar</button>
      @if(request('buscar_contado') || request('fecha_desde') || request('fecha_hasta'))
        <a href="{{ route('ventas.index') }}" class="btn btn-ghost" style="padding:8px 10px;">✕ Limpiar</a>
      @endif
    </form>
  </div>

  <div class="panel">
    <div style="overflow-x:auto;">
      <table style="width:100%; border-collapse:collapse;">
        <thead>
          <tr>
            @foreach(['#', 'Productos', 'Cant. Total', 'Total', 'Usuario', 'Fecha'] as $h)
              <th style="padding:10px 16px; text-align:left; font-size:9px; text-transform:uppercase; letter-spacing:1.5px; color:var(--text-dim); border-bottom:1px solid var(--border);">{{ $h }}</th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          @forelse($ventasContado as $v)
            <tr style="border-bottom:1px solid rgba(46,44,38,0.5);">
              <td style="padding:12px 16px; font-size:10px; color:var(--text-dim);">{{ $v->id }}</td>
              <td style="padding:12px 16px; font-size:12px; color:var(--text);">
                @foreach($v->detalles as $d)
                  <div>{{ $d->producto->nombre }} <span style="color:var(--text-dim);">x{{ $d->cantidad }}</span></div>
                @endforeach
              </td>
              <td style="padding:12px 16px; font-size:12px; color:var(--text-mid);">{{ $v->detalles->sum('cantidad') }}</td>
              <td style="padding:12px 16px; font-family:'Syne',sans-serif; font-weight:700; color:var(--green);">L {{ number_format($v->total, 2) }}</td>
              <td style="padding:12px 16px; font-size:11px; color:var(--text-dim);">{{ $v->usuario }}</td>
              <td style="padding:12px 16px; font-size:11px; color:var(--text-dim);">{{ $v->created_at->format('d/m/Y H:i') }}</td>
            </tr>
          @empty
            <tr><td colspan="6" style="padding:40px; text-align:center; color:var(--text-dim);">Sin ventas al contado.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($ventasContado->hasPages())
      <div style="padding:16px 20px; border-top:1px solid var(--border);">{{ $ventasContado->links() }}</div>
    @endif
  </div>
</div>

{{-- PANEL CRÉDITO --}}
<div id="panel-credito" style="display:none;">

  {{-- FILTROS CRÉDITO --}}
  <div class="panel" style="margin-bottom:16px; padding:16px 20px;">
    <form method="GET" action="{{ route('ventas.index') }}" style="display:flex; gap:8px; flex-wrap:wrap;">
      <input type="hidden" name="tab" value="credito">
      <input type="text" name="buscar_credito" value="{{ request('buscar_credito') }}"
        placeholder="Buscar cliente o producto..." class="form-control" style="width:220px;">
      <input type="date" name="fecha_desde_c" value="{{ request('fecha_desde_c') }}"
        class="form-control" style="width:150px;">
      <input type="date" name="fecha_hasta_c" value="{{ request('fecha_hasta_c') }}"
        class="form-control" style="width:150px;">
      <select name="estado_pago" class="form-control" style="width:150px;">
        <option value="">Todos los estados</option>
        <option value="pendiente" {{ request('estado_pago') === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
        <option value="pagado"    {{ request('estado_pago') === 'pagado'    ? 'selected' : '' }}>Pagado</option>
      </select>
      <button type="submit" class="btn btn-ghost" style="padding:8px 14px;">Filtrar</button>
      @if(request('buscar_credito') || request('fecha_desde_c') || request('fecha_hasta_c') || request('estado_pago'))
        <a href="{{ route('ventas.index') }}" class="btn btn-ghost" style="padding:8px 10px;">✕ Limpiar</a>
      @endif
    </form>
  </div>

  <div class="panel">
    <div style="overflow-x:auto;">
      <table style="width:100%; border-collapse:collapse;">
        <thead>
          <tr>
            @foreach(['#', 'Cliente', 'Productos', 'Total', 'Abono Inicial', 'Saldo', 'Vence', 'Estado', 'Acciones'] as $h)
              <th style="padding:10px 16px; text-align:left; font-size:9px; text-transform:uppercase; letter-spacing:1.5px; color:var(--text-dim); border-bottom:1px solid var(--border);">{{ $h }}</th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          @forelse($ventasCredito as $v)
            @php $vencida = $v->estaVencida(); @endphp
            <tr style="border-bottom:1px solid rgba(46,44,38,0.5); {{ $vencida ? 'background:rgba(239,68,68,0.04);' : '' }}">
              <td style="padding:12px 16px; font-size:10px; color:var(--text-dim);">{{ $v->id }}</td>
              <td style="padding:12px 16px; font-size:12px;">
                <div style="color:var(--text);">{{ $v->cliente_nombre }}</div>
                <div style="font-size:10px; color:var(--text-dim);">{{ $v->cliente_telefono }}</div>
              </td>
              <td style="padding:12px 16px; font-size:12px; color:var(--text-mid);">
                @foreach($v->detalles as $d)
                  <div>{{ $d->producto->nombre }} <span style="color:var(--text-dim);">x{{ $d->cantidad }}</span></div>
                @endforeach
              </td>
              <td style="padding:12px 16px; font-size:12px; color:var(--text-mid);">L {{ number_format($v->total, 2) }}</td>
              <td style="padding:12px 16px; font-size:12px; color:var(--green);">L {{ number_format($v->abono_inicial, 2) }}</td>
              <td style="padding:12px 16px; font-family:'Syne',sans-serif; font-weight:700; font-size:12px; color:{{ $v->saldo_pendiente > 0 ? 'var(--amber)' : 'var(--green)' }};">
                L {{ number_format($v->saldo_pendiente, 2) }}
              </td>
              <td style="padding:12px 16px; font-size:11px; color:{{ $vencida ? 'var(--red)' : 'var(--text-dim)' }};">
                {{ $v->fecha_limite_pago ? $v->fecha_limite_pago->format('d/m/Y') : '—' }}
                @if($vencida) <span>⚠️</span> @endif
              </td>
              <td style="padding:12px 16px;">
                @if($v->estado_pago === 'pagado')
                  <span style="background:rgba(34,197,94,0.1); color:var(--green); padding:2px 8px; border-radius:4px; font-size:10px;">PAGADO</span>
                @else
                  <span style="background:rgba(245,158,11,0.1); color:var(--amber); padding:2px 8px; border-radius:4px; font-size:10px;">PENDIENTE</span>
                @endif
              </td>
              <td style="padding:12px 16px;">
                <div style="display:flex; flex-direction:column; gap:6px;">
                  <a href="{{ route('abonos.historial', $v) }}" class="btn btn-ghost" style="padding:5px 10px; font-size:10px;">
                    Ver abonos
                  </a>
                  @if($v->estado_pago === 'pendiente')
                    <button onclick="abrirAbono({{ $v->id }}, '{{ $v->cliente_nombre }}', {{ $v->saldo_pendiente }})"
                      class="btn btn-primary" style="padding:5px 10px; font-size:10px;">
                      + Abonar
                    </button>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="9" style="padding:40px; text-align:center; color:var(--text-dim);">Sin ventas a crédito.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($ventasCredito->hasPages())
      <div style="padding:16px 20px; border-top:1px solid var(--border);">{{ $ventasCredito->links() }}</div>
    @endif
  </div>
</div>

{{-- MODAL ABONO --}}
<div id="modal-abono" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.7); z-index:999; align-items:center; justify-content:center;">
  <div style="background:var(--surface); border:1px solid var(--border); border-radius:12px; padding:28px; width:100%; max-width:400px; margin:20px;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
      <div style="font-family:'Syne',sans-serif; font-weight:700; font-size:16px;">Registrar Abono</div>
      <button onclick="cerrarAbono()" style="background:none; border:none; cursor:pointer; color:var(--text-dim); font-size:20px;">✕</button>
    </div>
    <div id="modal-cliente" style="font-size:12px; color:var(--text-dim); margin-bottom:8px;"></div>
    <div id="modal-saldo" style="font-family:'Syne',sans-serif; font-weight:700; font-size:18px; color:var(--amber); margin-bottom:20px;"></div>
    <form id="form-abono" method="POST">
      @csrf
      <div class="form-group">
        <label class="form-label">Monto del abono (L)</label>
        <input type="number" name="monto" id="abono-monto" class="form-control"
          min="1" step="0.01" placeholder="0.00" required>
      </div>
      <div class="form-group">
        <label class="form-label">Nota (opcional)</label>
        <input type="text" name="nota" class="form-control" placeholder="Ej: Pago en efectivo" maxlength="255">
      </div>
      <div style="display:flex; gap:10px; margin-top:8px;">
        <button type="submit" class="btn btn-primary" style="flex:1; justify-content:center;">Confirmar Abono</button>
        <button type="button" onclick="cerrarAbono()" class="btn btn-ghost">Cancelar</button>
      </div>
    </form>
  </div>
</div>

<script>
function abrirAbono(ventaId, clienteNombre, saldoPendiente) {
  document.getElementById('modal-cliente').textContent = 'Cliente: ' + clienteNombre;
  document.getElementById('modal-saldo').textContent   = 'Saldo pendiente: L ' + parseFloat(saldoPendiente).toFixed(2);
  document.getElementById('abono-monto').max           = saldoPendiente;
  document.getElementById('form-abono').action         = '/ventas/' + ventaId + '/abonos';
  document.getElementById('modal-abono').style.display = 'flex';
}

function cerrarAbono() {
  document.getElementById('modal-abono').style.display = 'none';
}

document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') cerrarAbono();
});

function showTab(tab) {
  document.getElementById('panel-contado').style.display = tab === 'contado' ? 'block' : 'none';
  document.getElementById('panel-credito').style.display = tab === 'credito' ? 'block' : 'none';
  document.getElementById('tab-contado').style.borderBottomColor = tab === 'contado' ? 'var(--amber)' : 'transparent';
  document.getElementById('tab-contado').style.color = tab === 'contado' ? 'var(--amber)' : 'var(--text-dim)';
  document.getElementById('tab-credito').style.borderBottomColor = tab === 'credito' ? 'var(--amber)' : 'transparent';
  document.getElementById('tab-credito').style.color = tab === 'credito' ? 'var(--amber)' : 'var(--text-dim)';
}

document.addEventListener('DOMContentLoaded', function() {
  const tab = new URLSearchParams(window.location.search).get('tab') || 'contado';
  showTab(tab);
});
</script>

@endsection