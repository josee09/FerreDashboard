<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
  body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
  h1 { font-size: 20px; margin-bottom: 4px; }
  .sub { font-size: 11px; color: #666; margin-bottom: 20px; }
  table { width: 100%; border-collapse: collapse; }
  th { background: #f59e0b; color: #000; padding: 8px 10px; text-align: left; font-size: 11px; }
  td { padding: 7px 10px; border-bottom: 1px solid #eee; font-size: 11px; }
  tr:nth-child(even) td { background: #fafafa; }
  .agotado { color: #ef4444; font-weight: bold; }
  .bajo { color: #f59e0b; font-weight: bold; }
  .ok { color: #22c55e; }
  .footer { margin-top: 20px; font-size: 10px; color: #999; text-align: right; }
</style>
</head>
<body>
  <h1>FerreControl — Reporte de Inventario</h1>
  <div class="sub">Generado el {{ now()->format('d/m/Y H:i') }} · Total: {{ $productos->count() }} productos</div>

  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Producto</th>
        <th>Categoría</th>
        <th>Precio</th>
        <th>Stock</th>
        <th>Registrado</th>
      </tr>
    </thead>
    <tbody>
      @foreach($productos as $p)
        <tr>
          <td>{{ $p->id }}</td>
          <td>{{ $p->nombre }}</td>
          <td>{{ $p->categoria }}</td>
          <td>L {{ number_format($p->precio, 2) }}</td>
          <td class="{{ $p->stock === 0 ? 'agotado' : ($p->stock <= 5 ? 'bajo' : 'ok') }}">
            {{ $p->stock === 0 ? 'AGOTADO' : $p->stock . ' uds' }}
          </td>
          <td>{{ $p->created_at->format('d/m/Y') }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
  <div class="footer">FerreControl · Sistema de Inventario</div>
</body>
</html>