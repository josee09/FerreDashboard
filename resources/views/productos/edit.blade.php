@extends('layouts.app')
@section('titulo', 'Editar Producto')

@section('contenido')

<div style="max-width:560px;">
  <div style="margin-bottom:24px;">
    <a href="{{ route('inventario.index') }}" style="font-size:11px; color:var(--text-dim); text-decoration:none;">← Volver al dashboard</a>
    <div style="font-family:'Syne',sans-serif; font-weight:800; font-size:24px; margin-top:8px;">
      Editar <span style="color:var(--amber);">Producto</span>
    </div>
  </div>

  <div class="panel">
    <div style="padding:24px;">
      <form method="POST" action="{{ route('productos.update', $producto) }}">
        @csrf @method('PUT')
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
          <div class="form-group">
            <label class="form-label">Nombre del Producto</label>
            <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $producto->nombre) }}" required>
            @error('nombre') <span style="color:var(--red);font-size:10px;">{{ $message }}</span> @enderror
          </div>
          <div class="form-group">
            <label class="form-label">Categoría</label>
            <select name="categoria" class="form-control" required>
              @foreach(['Herramienta','Electricidad','Plomería','Pintura','Seguridad'] as $cat)
                <option value="{{ $cat }}" {{ old('categoria', $producto->categoria) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Precio (L)</label>
            <input type="number" name="precio" class="form-control" value="{{ old('precio', $producto->precio) }}" step="0.01" min="0" required>
            @error('precio') <span style="color:var(--red);font-size:10px;">{{ $message }}</span> @enderror
          </div>
          <div class="form-group">
            <label class="form-label">Stock</label>
            <input type="number" name="stock" class="form-control" value="{{ old('stock', $producto->stock) }}" min="0" required>
            @error('stock') <span style="color:var(--red);font-size:10px;">{{ $message }}</span> @enderror
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Descripción</label>
          <input type="text" name="descripcion" class="form-control" value="{{ old('descripcion', $producto->descripcion) }}">
        </div>
        <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:8px;">
          <a href="{{ route('inventario.index') }}" class="btn btn-ghost">Cancelar</a>
          <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection