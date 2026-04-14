@extends('layouts.app')
@section('titulo', 'Dashboard')

@section('contenido')

{{-- TOPBAR --}}
<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:32px;">
  <div>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:26px; letter-spacing:-1px;">
      Panel de <span style="color:var(--amber);">Inventario</span>
    </div>
    <div style="font-size:11px; color:var(--text-dim); margin-top:4px;">
      {{ now()->isoFormat('dddd, D [de] MMMM YYYY') }}
    </div>
  </div>
  @if(auth()->user()->esAdmin())
  <a href="{{ route('productos.create') }}" class="btn btn-primary">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    Nuevo Producto
  </a>
@endif
</div>

{{-- STATS --}}
<div style="display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:32px;">
  <div class="panel" style="padding:20px;">
    <div style="font-size:10px; color:var(--text-dim); text-transform:uppercase; letter-spacing:1.5px; margin-bottom:12px;">Total Productos</div>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:28px; color:var(--amber);">{{ $totalProductos }}</div>
  </div>
  <div class="panel" style="padding:20px;">
    <div style="font-size:10px; color:var(--text-dim); text-transform:uppercase; letter-spacing:1.5px; margin-bottom:12px;">Ventas Hoy</div>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:28px; color:var(--green);">L {{ number_format($ventasHoy, 2) }}</div>
  </div>
  <div class="panel" style="padding:20px;">
    <div style="font-size:10px; color:var(--text-dim); text-transform:uppercase; letter-spacing:1.5px; margin-bottom:12px;">Stock Bajo</div>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:28px; color:var(--red);">{{ $stockBajo }}</div>
  </div>
  <div class="panel" style="padding:20px;">
    <div style="font-size:10px; color:var(--text-dim); text-transform:uppercase; letter-spacing:1.5px; margin-bottom:12px;">Ventas del Mes</div>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:28px;">L {{ number_format($ventasMes, 2) }}</div>
  </div>
</div>

{{-- ALERTA DE STOCK BAJO --}}
@if($productosAlerta->count() > 0)
  <div style="background:rgba(239,68,68,0.06); border:1px solid rgba(239,68,68,0.2); border-radius:var(--radius,10px); padding:16px 20px; margin-bottom:24px;">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
      <div style="display:flex; align-items:center; gap:8px;">
        <span style="font-size:16px;">⚠️</span>
        <span style="font-family:'Syne',sans-serif; font-weight:700; font-size:13px; color:var(--red);">
          {{ $productosAlerta->count() }} producto(s) con stock crítico
        </span>
      </div>
      <a href="{{ route('productos.index', ['stock' => 'bajo']) }}"
         style="font-size:10px; color:var(--red); text-decoration:none; text-transform:uppercase; letter-spacing:1px;">
        Ver todos →
      </a>
    </div>
    <div style="display:flex; flex-wrap:wrap; gap:8px;">
      @foreach($productosAlerta as $pa)
        <div style="background:rgba(239,68,68,0.08); border:1px solid rgba(239,68,68,0.15); border-radius:6px; padding:6px 12px; display:flex; align-items:center; gap:8px;">
          <span style="font-size:11px; color:var(--text);">{{ $pa->nombre }}</span>
          <span style="font-size:10px; font-weight:700; color:{{ $pa->stock === 0 ? 'var(--red)' : 'var(--amber)' }};">
            {{ $pa->stock === 0 ? 'AGOTADO' : $pa->stock . ' uds' }}
          </span>
          @if(auth()->user()->esAdmin())
            <a href="{{ route('productos.edit', $pa) }}"
               style="font-size:9px; color:var(--text-dim); text-decoration:none; text-transform:uppercase; letter-spacing:1px;">
              Reponer →
            </a>
          @endif
        </div>
      @endforeach
    </div>
  </div>
@endif

{{-- CONTENIDO PRINCIPAL --}}
<div style="display:grid; grid-template-columns:1fr 340px; gap:20px;">

  {{-- TABLA DE PRODUCTOS --}}
  <div class="panel">
    <div class="panel-header">
      <div class="panel-title">Inventario de Productos</div>
      {{-- Búsqueda --}}
      <form method="GET" action="{{ route('productos.index') }}" style="display:flex; gap:8px;">
        <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar producto..."
          class="form-control" style="width:180px; padding:6px 12px;">
        <button type="submit" class="btn btn-ghost" style="padding:6px 12px;">Buscar</button>
        @if(request('buscar'))
          <a href="{{ route('productos.index') }}" class="btn btn-ghost" style="padding:6px 10px;">✕</a>
        @endif
      </form>
    </div>

    {{-- FILTROS POR CATEGORÍA --}}
    <div style="display:flex; border-bottom:1px solid var(--border);">
      @php $cats = ['todos' => 'Todos', 'Herramienta' => 'Herramientas', 'Electricidad' => 'Electricidad', 'Plomería' => 'Plomería', 'Pintura' => 'Pintura']; @endphp
      @foreach($cats as $val => $label)
        <a href="{{ route('productos.index', array_merge(request()->query(), ['categoria' => $val])) }}"
           style="padding:12px 18px; font-size:11px; text-decoration:none; text-transform:uppercase; letter-spacing:1px; border-bottom:2px solid {{ request('categoria', 'todos') === $val ? 'var(--amber)' : 'transparent' }}; color:{{ request('categoria', 'todos') === $val ? 'var(--amber)' : 'var(--text-dim)' }};">
          {{ $label }}
        </a>
      @endforeach
    </div>

    {{-- TABLA --}}
    <div style="overflow-x:auto;">
      <table style="width:100%; border-collapse:collapse;">
        <thead>
          <tr>
            @foreach(['#', 'Producto', 'Categoría', 'Precio', 'Stock', 'Registrado', 'Acciones'] as $h)
              <th style="padding:10px 16px; text-align:left; font-size:9px; text-transform:uppercase; letter-spacing:1.5px; color:var(--text-dim); border-bottom:1px solid var(--border);">{{ $h }}</th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          @forelse($productos as $p)
            @php
              $stockColor = $p->stock === 0 ? 'var(--red)' : ($p->stock <= 5 ? 'var(--amber)' : 'var(--green)');
            @endphp
            <tr style="border-bottom:1px solid rgba(46,44,38,0.5);">
              <td style="padding:12px 16px; font-size:10px; color:var(--text-dim);">{{ $p->id }}</td>
              <td style="padding:12px 16px; font-size:12px; color:var(--text);">{{ $p->nombre }}</td>
              <td style="padding:12px 16px;">
                <span style="padding:2px 8px; border-radius:4px; font-size:9px; text-transform:uppercase; letter-spacing:1px; background:var(--amber-glow); color:var(--amber);">
                  {{ $p->categoria }}
                </span>
              </td>
              <td style="padding:12px 16px; font-size:12px; color:var(--text-mid);">L {{ number_format($p->precio, 2) }}</td>
              <td style="padding:12px 16px;">
                @if($p->stock === 0)
                  <span style="display:inline-flex; align-items:center; gap:5px; font-size:11px; color:var(--red); font-weight:600;">
                    <span style="width:6px;height:6px;border-radius:50%;background:var(--red);box-shadow:0 0 6px var(--red);display:inline-block;"></span>
                    AGOTADO
                  </span>
                @elseif($p->stock <= $stockMinimo)
                  <span style="display:inline-flex; align-items:center; gap:5px; font-size:11px; color:var(--amber);">
                    <span style="width:6px;height:6px;border-radius:50%;background:var(--amber);box-shadow:0 0 6px var(--amber);display:inline-block;"></span>
                    {{ $p->stock }} uds ⚠️
                  </span>
                @else
                  <span style="display:inline-flex; align-items:center; gap:5px; font-size:11px; color:var(--green);">
                    <span style="width:6px;height:6px;border-radius:50%;background:var(--green);display:inline-block;"></span>
                    {{ $p->stock }} uds
                  </span>
                @endif
              </td>
              <td style="padding:12px 16px; font-size:11px; color:var(--text-dim);">{{ $p->created_at->format('Y-m-d') }}</td>
              <td style="padding:12px 16px;">
              <div style="display:flex; gap:6px;">
                @if(auth()->user()->esAdmin())
                  <a href="{{ route('productos.edit', $p) }}" class="btn btn-ghost" style="padding:5px 10px; font-size:10px;">Editar</a>
                  <form method="POST" action="{{ route('productos.destroy', $p) }}" onsubmit="return confirm('¿Eliminar este producto?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger" style="padding:5px 10px; font-size:10px;">Eliminar</button>
                  </form>
                @endif
              </div>
            </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" style="padding:40px; text-align:center; color:var(--text-dim);">No se encontraron productos.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- COLUMNA DERECHA --}}
  <div style="display:flex; flex-direction:column; gap:20px;">

    {{-- REGISTRAR VENTA --}}
    <div class="panel">
      <div class="panel-header">
        <div class="panel-title">Registrar Venta</div>
        <div style="width:8px;height:8px;border-radius:50%;background:var(--green);box-shadow:0 0 8px var(--green);"></div>
      </div>
      <div style="padding:20px;">
        <form method="POST" action="{{ route('ventas.store') }}">
          @csrf
          <div class="form-group">
            <label class="form-label">Producto</label>
            <select name="producto_id" class="form-control" required>
              <option value="">Seleccionar Producto</option>
              @foreach($productos->where('stock', '>', 0) as $p)
                <option value="{{ $p->id }}">{{ $p->nombre }} ({{ $p->stock }} disp.)</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Cantidad</label>
            <input type="number" name="cantidad" class="form-control" min="1" value="1" required>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">
            ✓ Confirmar Venta
          </button>
        </form>
      </div>
    </div>

    {{-- ÚLTIMAS VENTAS --}}
    <div class="panel">
      <div class="panel-header">
        <div class="panel-title">Últimas Ventas</div>
        <a href="{{ route('ventas.index') }}" class="btn btn-ghost" style="padding:5px 10px; font-size:10px;">Ver todas</a>
      </div>
      <div style="padding:0 16px 16px;">
        @forelse($ultimasVentas as $v)
          <div style="display:flex; align-items:center; gap:12px; padding:10px 0; border-bottom:1px solid rgba(46,44,38,0.5);">
            <div style="width:30px;height:30px;background:var(--amber-glow);border:1px solid var(--amber-dim);border-radius:6px;display:flex;align-items:center;justify-content:center;color:var(--amber);font-size:14px;flex-shrink:0;">↓</div>
            <div style="flex:1; min-width:0;">
              <div style="font-size:12px; color:var(--text); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                {{ $v->producto->nombre }}
              </div>
              <div style="font-size:10px; color:var(--text-dim); margin-top:2px;">
                {{ $v->cantidad }} uds · {{ $v->created_at->format('d/m H:i') }}
              </div>
            </div>
            <div style="font-family:'Syne',sans-serif; font-weight:700; font-size:12px; color:var(--green); white-space:nowrap;">
              L {{ number_format($v->total, 2) }}
            </div>
          </div>
        @empty
          <p style="font-size:12px; color:var(--text-dim); padding:16px 0;">Sin ventas aún.</p>
        @endforelse
      </div>
    </div>

  </div>
</div>

@endsection