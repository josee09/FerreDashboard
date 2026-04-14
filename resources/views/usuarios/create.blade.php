@extends('layouts.app')
@section('titulo', 'Nuevo Usuario')

@section('contenido')

<div style="max-width:520px;">
  <div style="margin-bottom:24px;">
    <a href="{{ route('usuarios.index') }}" style="font-size:11px; color:var(--text-dim); text-decoration:none;">← Volver a usuarios</a>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:24px; margin-top:8px; letter-spacing:-1px;">
      Nuevo <span style="color:var(--amber);">Usuario</span>
    </div>
  </div>

  <div class="panel" style="padding:28px;">
    <form method="POST" action="{{ route('usuarios.store') }}">
      @csrf

      <div class="form-group">
        <label class="form-label">Nombre completo</label>
        <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'border-red' : '' }}"
          value="{{ old('name') }}" placeholder="Nombre del usuario" minlength="3" maxlength="100" required>
        @error('name') <div style="color:var(--red); font-size:11px; margin-top:4px;">{{ $message }}</div> @enderror
      </div>

      <div class="form-group">
        <label class="form-label">Correo electrónico</label>
        <input type="email" name="email" class="form-control {{ $errors->has('email') ? 'border-red' : '' }}"
          value="{{ old('email') }}" placeholder="correo@ejemplo.com" required>
        @error('email') <div style="color:var(--red); font-size:11px; margin-top:4px;">{{ $message }}</div> @enderror
      </div>

      <div class="form-group">
        <label class="form-label">Rol</label>
        <select name="role" class="form-control" required>
          <option value="cajero" {{ old('role') === 'cajero' ? 'selected' : '' }}>Cajero</option>
          <option value="admin"  {{ old('role') === 'admin'  ? 'selected' : '' }}>Administrador</option>
        </select>
      </div>

      <div class="form-group">
        <label class="form-label">Contraseña</label>
        <input type="password" name="password" class="form-control {{ $errors->has('password') ? 'border-red' : '' }}"
          placeholder="Mínimo 8 caracteres" minlength="8" required>
        @error('password') <div style="color:var(--red); font-size:11px; margin-top:4px;">{{ $message }}</div> @enderror
      </div>

      <div class="form-group">
        <label class="form-label">Confirmar contraseña</label>
        <input type="password" name="password_confirmation" class="form-control"
          placeholder="Repite la contraseña" minlength="8" required>
      </div>

      <div style="display:flex; gap:10px; margin-top:24px;">
        <button type="submit" class="btn btn-primary" style="flex:1; justify-content:center;">Crear Usuario</button>
        <a href="{{ route('usuarios.index') }}" class="btn btn-ghost">Cancelar</a>
      </div>
    </form>
  </div>
</div>

@endsection