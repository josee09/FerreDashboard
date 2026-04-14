@extends('layouts.app')
@section('titulo', 'Editar Usuario')

@section('contenido')

<div style="max-width:520px;">
  <div style="margin-bottom:24px;">
    <a href="{{ route('usuarios.index') }}" style="font-size:11px; color:var(--text-dim); text-decoration:none;">← Volver a usuarios</a>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:24px; margin-top:8px; letter-spacing:-1px;">
      Editar <span style="color:var(--amber);">Usuario</span>
    </div>
  </div>

  <div class="panel" style="padding:28px;">
    <form method="POST" action="{{ route('usuarios.update', $usuario) }}">
      @csrf @method('PUT')

      <div class="form-group">
        <label class="form-label">Nombre completo</label>
        <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'border-red' : '' }}"
          value="{{ old('name', $usuario->name) }}" minlength="3" maxlength="100" required>
        @error('name') <div style="color:var(--red); font-size:11px; margin-top:4px;">{{ $message }}</div> @enderror
      </div>

      <div class="form-group">
        <label class="form-label">Correo electrónico</label>
        <input type="email" name="email" class="form-control {{ $errors->has('email') ? 'border-red' : '' }}"
          value="{{ old('email', $usuario->email) }}" required>
        @error('email') <div style="color:var(--red); font-size:11px; margin-top:4px;">{{ $message }}</div> @enderror
      </div>

      <div class="form-group">
        <label class="form-label">Rol</label>
        <select name="role" class="form-control" required {{ $usuario->id === auth()->id() ? 'disabled' : '' }}>
          <option value="cajero" {{ old('role', $usuario->role) === 'cajero' ? 'selected' : '' }}>Cajero</option>
          <option value="admin"  {{ old('role', $usuario->role) === 'admin'  ? 'selected' : '' }}>Administrador</option>
        </select>
        @if($usuario->id === auth()->id())
          <input type="hidden" name="role" value="{{ $usuario->role }}">
          <div style="font-size:10px; color:var(--text-dim); margin-top:4px;">No puedes cambiar tu propio rol.</div>
        @endif
      </div>

      <div style="display:flex; gap:10px; margin-top:24px;">
        <button type="submit" class="btn btn-primary" style="flex:1; justify-content:center;">Guardar Cambios</button>
        <a href="{{ route('usuarios.index') }}" class="btn btn-ghost">Cancelar</a>
      </div>
    </form>
  </div>
</div>

@endsection