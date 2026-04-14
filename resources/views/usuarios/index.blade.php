@extends('layouts.app')
@section('titulo', 'Usuarios')

@section('contenido')

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:32px;">
  <div>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:26px; letter-spacing:-1px;">
      Gestión de <span style="color:var(--amber);">Usuarios</span>
    </div>
    <div style="font-size:11px; color:var(--text-dim); margin-top:4px;">
      {{ $usuarios->count() }} usuarios registrados
    </div>
  </div>
  <a href="{{ route('usuarios.create') }}" class="btn btn-primary">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    Nuevo Usuario
  </a>
</div>

<div class="panel">
  <div style="overflow-x:auto;">
    <table style="width:100%; border-collapse:collapse;">
      <thead>
        <tr>
          @foreach(['#', 'Nombre', 'Email', 'Rol', 'Estado', 'Registrado', 'Acciones'] as $h)
            <th style="padding:10px 16px; text-align:left; font-size:9px; text-transform:uppercase; letter-spacing:1.5px; color:var(--text-dim); border-bottom:1px solid var(--border);">{{ $h }}</th>
          @endforeach
        </tr>
      </thead>
      <tbody>
        @foreach($usuarios as $u)
          <tr style="border-bottom:1px solid rgba(46,44,38,0.5); opacity:{{ $u->activo ? '1' : '0.5' }};">
            <td style="padding:12px 16px; font-size:10px; color:var(--text-dim);">{{ $u->id }}</td>
            <td style="padding:12px 16px;">
              <div style="display:flex; align-items:center; gap:10px;">
                <div style="width:32px; height:32px; border-radius:50%; background:var(--amber-glow); border:1px solid var(--amber); display:flex; align-items:center; justify-content:center; font-family:'Syne',sans-serif; font-weight:700; font-size:11px; color:var(--amber);">
                  {{ strtoupper(substr($u->name, 0, 2)) }}
                </div>
                <div>
                  <div style="font-size:12px; color:var(--text);">{{ $u->name }}</div>
                  @if($u->id === auth()->id())
                    <div style="font-size:9px; color:var(--amber);">Tú</div>
                  @endif
                </div>
              </div>
            </td>
            <td style="padding:12px 16px; font-size:11px; color:var(--text-dim);">{{ $u->email }}</td>
            <td style="padding:12px 16px;">
              <span style="padding:2px 8px; border-radius:4px; font-size:9px; text-transform:uppercase; letter-spacing:1px;
                background:{{ $u->esAdmin() ? 'rgba(245,158,11,0.1)' : 'rgba(99,102,241,0.1)' }};
                color:{{ $u->esAdmin() ? 'var(--amber)' : '#818cf8' }};">
                {{ $u->esAdmin() ? 'Administrador' : 'Cajero' }}
              </span>
            </td>
            <td style="padding:12px 16px;">
              <span style="display:inline-flex; align-items:center; gap:5px; font-size:11px; color:{{ $u->activo ? 'var(--green)' : 'var(--red)' }};">
                <span style="width:6px;height:6px;border-radius:50%;background:{{ $u->activo ? 'var(--green)' : 'var(--red)' }};display:inline-block;"></span>
                {{ $u->activo ? 'Activo' : 'Inactivo' }}
              </span>
            </td>
            <td style="padding:12px 16px; font-size:11px; color:var(--text-dim);">{{ $u->created_at->format('d/m/Y') }}</td>
            <td style="padding:12px 16px;">
              <div style="display:flex; gap:6px;">
                <a href="{{ route('usuarios.edit', $u) }}" class="btn btn-ghost" style="padding:5px 10px; font-size:10px;">Editar</a>
                @if($u->id !== auth()->id())
                  <form method="POST" action="{{ route('usuarios.toggle', $u) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-ghost" style="padding:5px 10px; font-size:10px; color:{{ $u->activo ? 'var(--red)' : 'var(--green)' }};">
                      {{ $u->activo ? 'Desactivar' : 'Activar' }}
                    </button>
                  </form>
                @endif
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

@endsection