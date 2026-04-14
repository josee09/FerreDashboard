@extends('layouts.app')
@section('titulo', 'Mi Perfil')

@section('contenido')

<div style="max-width:560px;">
  <div style="margin-bottom:32px;">
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:26px; letter-spacing:-1px;">
      Mi <span style="color:var(--amber);">Perfil</span>
    </div>
    <div style="font-size:11px; color:var(--text-dim); margin-top:4px;">
      Actualiza tu información personal y contraseña
    </div>
  </div>

  {{-- AVATAR --}}
  <div style="display:flex; align-items:center; gap:16px; margin-bottom:28px;">
    <div style="width:60px; height:60px; background:var(--amber); border-radius:12px; display:flex; align-items:center; justify-content:center; font-family:'Syne',sans-serif; font-weight:800; font-size:22px; color:#000;">
      {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
    </div>
    <div>
      <div style="font-family:'Syne',sans-serif; font-weight:700; font-size:16px;">{{ auth()->user()->name }}</div>
      <div style="font-size:11px; color:var(--text-dim); margin-top:2px;">{{ auth()->user()->email }}</div>
      <span style="padding:2px 8px; border-radius:4px; font-size:9px; text-transform:uppercase; letter-spacing:1px; margin-top:6px; display:inline-block;
        background:{{ auth()->user()->esAdmin() ? 'rgba(245,158,11,0.1)' : 'rgba(99,102,241,0.1)' }};
        color:{{ auth()->user()->esAdmin() ? 'var(--amber)' : '#818cf8' }};">
        {{ auth()->user()->esAdmin() ? 'Administrador' : 'Cajero' }}
      </span>
    </div>
  </div>

  {{-- INFORMACIÓN PERSONAL --}}
  <div class="panel" style="margin-bottom:20px;">
    <div class="panel-header">
      <div class="panel-title">Información Personal</div>
    </div>
    <div style="padding:24px;">
      <form method="POST" action="{{ route('perfil.info') }}">
        @csrf @method('PUT')

        <div class="form-group">
          <label class="form-label">Nombre completo</label>
          <input type="text" name="name" class="form-control"
            value="{{ old('name', auth()->user()->name) }}"
            minlength="3" maxlength="100" required>
          @error('name') <div style="color:var(--red); font-size:11px; margin-top:4px;">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
          <label class="form-label">Correo electrónico</label>
          <input type="email" name="email" class="form-control"
            value="{{ old('email', auth()->user()->email) }}" required>
          @error('email') <div style="color:var(--red); font-size:11px; margin-top:4px;">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Guardar cambios</button>
      </form>
    </div>
  </div>

  {{-- CAMBIAR CONTRASEÑA --}}
  <div class="panel">
    <div class="panel-header">
      <div class="panel-title">Cambiar Contraseña</div>
    </div>
    <div style="padding:24px;">
      <form method="POST" action="{{ route('perfil.password') }}">
        @csrf @method('PUT')

        <div class="form-group">
          <label class="form-label">Contraseña actual</label>
          <input type="password" name="password_actual" class="form-control"
            placeholder="Tu contraseña actual" required>
        </div>

        <div class="form-group">
          <label class="form-label">Nueva contraseña</label>
          <input type="password" name="password" class="form-control"
            placeholder="Mínimo 8 caracteres" minlength="8" required>
          @error('password') <div style="color:var(--red); font-size:11px; margin-top:4px;">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
          <label class="form-label">Confirmar nueva contraseña</label>
          <input type="password" name="password_confirmation" class="form-control"
            placeholder="Repite la nueva contraseña" minlength="8" required>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar contraseña</button>
      </form>
    </div>
  </div>

</div>

@endsection