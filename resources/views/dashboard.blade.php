@extends('layouts.app')
@section('titulo', 'Dashboard')

@section('contenido')
@if($errors->any())
  <div class="alert alert-error" style="margin-bottom:20px;">
    <div>
      @foreach($errors->all() as $error)
        <div>✕ {{ $error }}</div>
      @endforeach
    </div>
  </div>
@endif

<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:32px;">
  <div>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:26px; letter-spacing:-1px;">
      Panel <span style="color:var(--amber);">Principal</span>
    </div>
    <div style="font-size:11px; color:var(--text-dim); margin-top:4px;">
      {{ now()->isoFormat('dddd, D [de] MMMM YYYY') }}
    </div>
  </div>
</div>

{{-- STATS --}}
<div style="display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:32px;">
  <div class="panel" style="padding:20px;">
    <div style="font-size:10px; color:var(--text-dim); text-transform:uppercase; letter-spacing:1.5px; margin-bottom:12px;">Total Productos</div>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:28px; color:var(--amber);">{{ $totalProductos }}</div>
    <div style="font-size:10px; color:var(--text-dim); margin-top:6px;">
      <a href="{{ route('inventario.index') }}" style="color:var(--amber); text-decoration:none;">Ver inventario →</a>
    </div>
  </div>
  <div class="panel" style="padding:20px;">
    <div style="font-size:10px; color:var(--text-dim); text-transform:uppercase; letter-spacing:1.5px; margin-bottom:12px;">Ventas Hoy</div>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:28px; color:var(--green);">L {{ number_format($ventasHoy, 2) }}</div>
    <div style="font-size:10px; color:var(--text-dim); margin-top:6px;">{{ now()->format('d/m/Y') }}</div>
  </div>
  <div class="panel" style="padding:20px;">
    <div style="font-size:10px; color:var(--text-dim); text-transform:uppercase; letter-spacing:1.5px; margin-bottom:12px;">Stock Crítico</div>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:28px; color:var(--red);">{{ $stockBajo }}</div>
    <div style="font-size:10px; margin-top:6px;">
      <a href="{{ route('inventario.index', ['stock' => 'bajo']) }}" style="color:var(--red); text-decoration:none;">Ver productos →</a>
    </div>
  </div>
  <div class="panel" style="padding:20px;">
    <div style="font-size:10px; color:var(--text-dim); text-transform:uppercase; letter-spacing:1.5px; margin-bottom:12px;">Ventas del Mes</div>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:28px;">L {{ number_format($ventasMes, 2) }}</div>
    <div style="font-size:10px; color:var(--text-dim); margin-top:6px;">{{ now()->isoFormat('MMMM YYYY') }}</div>
  </div>
</div>

{{-- NOTIFICACIONES --}}
@if($creditosVencidos->count() > 0 || $creditosPorVencer->count() > 0)
  <div style="display:flex; flex-direction:column; gap:12px; margin-bottom:28px;">

    {{-- VENCIDOS --}}
    @if($creditosVencidos->count() > 0)
      <div style="background:rgba(239,68,68,0.06); border:1px solid rgba(239,68,68,0.2); border-radius:10px; padding:16px 20px;">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
          <div style="display:flex; align-items:center; gap:8px;">
            <span style="font-size:16px;">🔴</span>
            <span style="font-family:'Syne',sans-serif; font-weight:700; font-size:13px; color:var(--red);">
              {{ $creditosVencidos->count() }} crédito(s) VENCIDO(S)
            </span>
          </div>
          <a href="{{ route('ventas.index', ['tab' => 'credito', 'estado_pago' => 'pendiente']) }}"
             style="font-size:10px; color:var(--red); text-decoration:none; text-transform:uppercase; letter-spacing:1px;">
            Ver todos →
          </a>
        </div>
        <div style="display:flex; flex-wrap:wrap; gap:8px;">
          @foreach($creditosVencidos as $cv)
            <div style="background:rgba(239,68,68,0.08); border:1px solid rgba(239,68,68,0.15); border-radius:6px; padding:8px 12px;">
              <div style="font-size:11px; color:var(--text); font-weight:600;">{{ $cv->cliente_nombre }}</div>
              <div style="font-size:10px; color:var(--text-dim);">{{ $cv->cliente_telefono }}</div>
              <div style="font-size:11px; color:var(--red); font-weight:700; margin-top:4px;">L {{ number_format($cv->saldo_pendiente, 2) }}</div>
              <div style="font-size:9px; color:var(--text-dim); margin-top:2px;">Venció: {{ $cv->fecha_limite_pago->format('d/m/Y') }}</div>
              <a href="{{ route('abonos.historial', $cv) }}"
                 style="font-size:9px; color:var(--red); text-decoration:none; text-transform:uppercase; letter-spacing:1px; margin-top:4px; display:inline-block;">
                Ver abonos →
              </a>
            </div>
          @endforeach
        </div>
      </div>
    @endif

    {{-- POR VENCER --}}
    @if($creditosPorVencer->count() > 0)
      <div style="background:rgba(245,158,11,0.06); border:1px solid rgba(245,158,11,0.2); border-radius:10px; padding:16px 20px;">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
          <div style="display:flex; align-items:center; gap:8px;">
            <span style="font-size:16px;">🟡</span>
            <span style="font-family:'Syne',sans-serif; font-weight:700; font-size:13px; color:var(--amber);">
              {{ $creditosPorVencer->count() }} crédito(s) por vencer en 3 días
            </span>
          </div>
          <a href="{{ route('ventas.index', ['tab' => 'credito', 'estado_pago' => 'pendiente']) }}"
             style="font-size:10px; color:var(--amber); text-decoration:none; text-transform:uppercase; letter-spacing:1px;">
            Ver todos →
          </a>
        </div>
        <div style="display:flex; flex-wrap:wrap; gap:8px;">
          @foreach($creditosPorVencer as $cpv)
            <div style="background:rgba(245,158,11,0.08); border:1px solid rgba(245,158,11,0.15); border-radius:6px; padding:8px 12px;">
              <div style="font-size:11px; color:var(--text); font-weight:600;">{{ $cpv->cliente_nombre }}</div>
              <div style="font-size:10px; color:var(--text-dim);">{{ $cpv->cliente_telefono }}</div>
              <div style="font-size:11px; color:var(--amber); font-weight:700; margin-top:4px;">L {{ number_format($cpv->saldo_pendiente, 2) }}</div>
              <div style="font-size:9px; color:var(--text-dim); margin-top:2px;">Vence: {{ $cpv->fecha_limite_pago->format('d/m/Y') }}</div>
              <a href="{{ route('abonos.historial', $cpv) }}"
                 style="font-size:9px; color:var(--amber); text-decoration:none; text-transform:uppercase; letter-spacing:1px; margin-top:4px; display:inline-block;">
                Ver abonos →
              </a>
            </div>
          @endforeach
        </div>
      </div>
    @endif

  </div>
@endif

{{-- CONTENIDO PRINCIPAL --}}
<div style="display:grid; grid-template-columns:1fr 340px; gap:20px;">

  {{-- GRÁFICA + ÚLTIMAS VENTAS --}}
  <div style="display:flex; flex-direction:column; gap:20px;">

    {{-- GRÁFICA --}}
    <div class="panel">
      <div class="panel-header">
        <div class="panel-title">Ventas — Últimos 7 días</div>
      </div>
      <div style="padding:20px;">
        <div style="display:flex; align-items:flex-end; gap:8px; height:120px;">
          @php $maxVenta = max(array_column($ventasSemana, 'total')) ?: 1; @endphp
          @foreach($ventasSemana as $dia)
            @php $altura = max(4, ($dia['total'] / $maxVenta) * 100); @endphp
            <div style="flex:1; display:flex; flex-direction:column; align-items:center; gap:6px;">
              <div style="font-size:9px; color:var(--text-dim);">
                {{ $dia['total'] > 0 ? 'L' . number_format($dia['total'], 0) : '' }}
              </div>
              <div style="width:100%; height:{{ $altura }}px; background:{{ $dia['total'] > 0 ? 'var(--amber)' : 'var(--border)' }}; border-radius:4px 4px 0 0; transition:all 0.3s;"></div>
              <div style="font-size:10px; color:var(--text-dim);">{{ $dia['dia'] }}</div>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    {{-- ÚLTIMAS VENTAS --}}
    <div class="panel">
      <div class="panel-header">
        <div class="panel-title">Últimas Ventas</div>
        <a href="{{ route('ventas.index') }}" class="btn btn-ghost" style="padding:5px 10px; font-size:10px;">Ver todas</a>
      </div>
      <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse;">
          <thead>
            <tr>
              @foreach(['Producto', 'Cantidad', 'Total', 'Usuario', 'Fecha'] as $h)
                <th style="padding:10px 16px; text-align:left; font-size:9px; text-transform:uppercase; letter-spacing:1.5px; color:var(--text-dim); border-bottom:1px solid var(--border);">{{ $h }}</th>
              @endforeach
            </tr>
          </thead>
          <tbody>
            @forelse($ultimasVentas as $v)
              <tr style="border-bottom:1px solid rgba(46,44,38,0.5);">
                <td style="padding:10px 16px; font-size:12px; color:var(--text);">
                  @foreach($v->detalles as $d)
                    <div>{{ $d->producto->nombre }} <span style="color:var(--text-dim);">x{{ $d->cantidad }}</span></div>
                  @endforeach
                </td>
                <td style="padding:10px 16px; font-size:12px; color:var(--text-mid);">{{ $v->cantidad }}</td>
                <td style="padding:10px 16px; font-family:'Syne',sans-serif; font-weight:700; font-size:12px; color:var(--green);">L {{ number_format($v->total, 2) }}</td>
                <td style="padding:10px 16px; font-size:11px; color:var(--text-dim);">{{ $v->usuario }}</td>
                <td style="padding:10px 16px; font-size:11px; color:var(--text-dim);">{{ $v->created_at->format('d/m H:i') }}</td>
              </tr>
            @empty
              <tr><td colspan="5" style="padding:32px; text-align:center; color:var(--text-dim);">Sin ventas aún.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  </div>

  {{-- REGISTRAR VENTA CON CARRITO --}}
<div class="panel" style="align-self:start;">
  <div class="panel-header">
    <div class="panel-title">Registrar Venta</div>
    <div style="width:8px;height:8px;border-radius:50%;background:var(--green);box-shadow:0 0 8px var(--green);"></div>
  </div>
  <div style="padding:20px;">
    <form method="POST" action="{{ route('ventas.store') }}" id="form-venta">
      @csrf

      {{-- TIPO DE VENTA --}}
      <div class="form-group">
        <label class="form-label">Tipo de Venta</label>
        <div style="display:flex; gap:8px;">
          <label style="flex:1; display:flex; align-items:center; gap:8px; padding:8px 12px; background:var(--surface2); border:1px solid var(--border); border-radius:7px; cursor:pointer; font-size:12px;">
            <input type="radio" name="tipo" value="contado" checked onchange="toggleCredito(this)"> Contado
          </label>
          <label style="flex:1; display:flex; align-items:center; gap:8px; padding:8px 12px; background:var(--surface2); border:1px solid var(--border); border-radius:7px; cursor:pointer; font-size:12px;">
            <input type="radio" name="tipo" value="credito" onchange="toggleCredito(this)"> Crédito
          </label>
        </div>
      </div>

      {{-- CARRITO DE PRODUCTOS --}}
      <div class="form-group">
        <label class="form-label">Productos</label>
        <div id="carrito" style="display:flex; flex-direction:column; gap:8px; margin-bottom:8px;"></div>
        <button type="button" onclick="agregarLinea()" class="btn btn-ghost" style="width:100%; justify-content:center; font-size:11px;">
          + Agregar producto
        </button>
      </div>

      {{-- RESUMEN --}}
      <div id="resumen" style="display:none; background:var(--surface2); border:1px solid var(--border); border-radius:7px; padding:12px; margin-bottom:14px;">
        <div style="display:flex; justify-content:space-between; font-size:11px; color:var(--text-dim); margin-bottom:6px;">
          <span>Subtotal</span>
          <span id="res-subtotal">L 0.00</span>
        </div>
        <div style="border-top:1px solid var(--border); padding-top:8px; margin-top:4px; display:flex; justify-content:space-between; font-family:'Syne',sans-serif; font-weight:700; font-size:14px;">
          <span>Total</span>
          <span id="res-total" style="color:var(--amber);">L 0.00</span>
        </div>
      </div>

      {{-- CAMPOS CRÉDITO --}}
      <div id="campos-credito" style="display:none;">
        <div style="border-top:1px solid var(--border); padding-top:14px; margin-bottom:14px;">
          <div style="font-size:10px; color:var(--amber); text-transform:uppercase; letter-spacing:1.5px; margin-bottom:12px;">Datos del Cliente</div>
          <div class="form-group">
            <label class="form-label">Nombre del Cliente</label>
            <input type="text" name="cliente_nombre" class="form-control" placeholder="Nombre completo" minlength="3" maxlength="100">
          </div>
          <div class="form-group">
            <label class="form-label">Teléfono</label>
            <input type="text" name="cliente_telefono" class="form-control" placeholder="0000-0000" minlength="8" maxlength="15">
          </div>
          <div class="form-group">
            <label class="form-label">Abono Inicial (L)</label>
            <input type="number" name="abono_inicial" id="abono-input" class="form-control" min="0" step="0.01" placeholder="0.00" oninput="calcularSaldo()">
          </div>
          <div id="saldo-preview" style="display:none; font-size:11px; color:var(--amber); margin-top:-8px; margin-bottom:12px;"></div>
          <div class="form-group">
            <label class="form-label">Fecha Límite de Pago</label>
            <input type="date" name="fecha_limite_pago" class="form-control" min="{{ now()->addDay()->format('Y-m-d') }}">
          </div>
        </div>
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">
        ✓ Confirmar Venta
      </button>
    </form>
  </div>
</div>

<script>
// Datos de productos para JS
const productos = {!! json_encode($productosJs) !!};
let lineaCount = 0;

function agregarLinea() {
  const carrito = document.getElementById('carrito');
  const idx = lineaCount++;
  const div = document.createElement('div');
  div.id = `linea-${idx}`;
  div.style.cssText = 'background:var(--surface2);border:1px solid var(--border);border-radius:7px;padding:10px;';

  let options = '<option value="">— Producto —</option>';
  productos.forEach(p => {
    options += `<option value="${p.id}" data-precio="${p.precio}" data-stock="${p.stock}">${p.nombre} (${p.stock} disp.)</option>`;
  });

  div.innerHTML = `
    <div style="display:flex; gap:6px; align-items:flex-start;">
      <select name="items[${idx}][producto_id]" class="form-control" style="flex:2;" onchange="onProductoChange(this, ${idx})" required>
        ${options}
      </select>
      <input type="number" name="items[${idx}][cantidad]" class="form-control" style="flex:1; width:60px;"
        min="1" value="1" placeholder="Cant." oninput="actualizarLinea(${idx})" required>
      <button type="button" onclick="eliminarLinea(${idx})" style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.2);color:var(--red);border-radius:6px;padding:8px 10px;cursor:pointer;font-size:14px;flex-shrink:0;">✕</button>
    </div>
    <div id="info-${idx}" style="display:none; margin-top:8px; display:flex; justify-content:space-between; font-size:11px; color:var(--text-dim); padding:0 2px;">
      <span id="precio-unit-${idx}"></span>
      <span id="subtotal-${idx}" style="color:var(--amber); font-weight:700;"></span>
    </div>
  `;
  carrito.appendChild(div);
  actualizarResumen();
}

function onProductoChange(sel, idx) {
  actualizarLinea(idx);
}

function actualizarLinea(idx) {
  const sel = document.querySelector(`select[name="items[${idx}][producto_id]"]`);
  const cantInput = document.querySelector(`input[name="items[${idx}][cantidad]"]`);
  if (!sel || !sel.value) return;

  const opt = sel.options[sel.selectedIndex];
  const precio = parseFloat(opt.dataset.precio) || 0;
  const stock  = parseInt(opt.dataset.stock) || 0;
  const cant   = parseInt(cantInput.value) || 1;

  // Limitar cantidad al stock disponible
  if (cant > stock) cantInput.value = stock;

  const subtotal = precio * (parseInt(cantInput.value) || 1);
  document.getElementById(`precio-unit-${idx}`).textContent = `L ${precio.toFixed(2)} c/u`;
  document.getElementById(`subtotal-${idx}`).textContent = `Subtotal: L ${subtotal.toFixed(2)}`;
  document.getElementById(`info-${idx}`).style.display = 'flex';
  actualizarResumen();
}

function eliminarLinea(idx) {
  const el = document.getElementById(`linea-${idx}`);
  if (el) el.remove();
  actualizarResumen();
}

function actualizarResumen() {
  let total = 0;
  document.querySelectorAll('[name^="items["]').forEach(el => {
    if (el.name.includes('[cantidad]')) {
      const idx = el.name.match(/\[(\d+)\]/)[1];
      const sel = document.querySelector(`select[name="items[${idx}][producto_id]"]`);
      if (sel && sel.value) {
        const precio = parseFloat(sel.options[sel.selectedIndex].dataset.precio) || 0;
        total += precio * (parseInt(el.value) || 0);
      }
    }
  });

  const resumen = document.getElementById('resumen');
  resumen.style.display = total > 0 ? 'block' : 'none';
  document.getElementById('res-subtotal').textContent = `L ${total.toFixed(2)}`;
  document.getElementById('res-total').textContent    = `L ${total.toFixed(2)}`;
  calcularSaldo();
}

function calcularSaldo() {
  const totalText = document.getElementById('res-total');
  if (!totalText) return;
  const total  = parseFloat(totalText.textContent.replace('L ', '')) || 0;
  const abono  = parseFloat(document.getElementById('abono-input')?.value) || 0;
  const saldo  = total - abono;
  const preview = document.getElementById('saldo-preview');
  if (preview && document.querySelector('input[name="tipo"][value="credito"]').checked) {
    preview.style.display = 'block';
    preview.textContent   = `Saldo pendiente: L ${Math.max(0, saldo).toFixed(2)}`;
  }
}

function toggleCredito(el) {
  document.getElementById('campos-credito').style.display = el.value === 'credito' ? 'block' : 'none';
  actualizarResumen();
}

// Validación nombre y teléfono
document.addEventListener('DOMContentLoaded', function() {
  agregarLinea(); // Agregar una línea por defecto

  document.querySelector('input[name="cliente_nombre"]')?.addEventListener('input', function() {
    this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
  });
  document.querySelector('input[name="cliente_telefono"]')?.addEventListener('input', function() {
    this.value = this.value.replace(/[^0-9\-\+\s]/g, '');
  });
});
</script>
</div>

@endsection