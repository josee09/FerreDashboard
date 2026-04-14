<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FerreControl – @yield('titulo', 'Dashboard')</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  :root {
    --bg:#0f0e0c; --surface:#1a1915; --surface2:#242219;
    --border:#2e2c26; --amber:#f59e0b; --amber-dim:#92600a;
    --amber-glow:rgba(245,158,11,0.12); --red:#ef4444;
    --green:#22c55e; --blue:#60a5fa; --text:#e8e4d9;
    --text-dim:#7a7668; --text-mid:#a8a296; --radius:10px;
  }
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family:'DM Mono',monospace; background:var(--bg); color:var(--text); min-height:100vh; }
  .sidebar { position:fixed; left:0; top:0; bottom:0; width:220px; background:var(--surface); border-right:1px solid var(--border); display:flex; flex-direction:column; z-index:100; }
  .sidebar-logo { padding:24px 20px 20px; border-bottom:1px solid var(--border); }
  .sidebar-logo .brand { font-family:'Syne',sans-serif; font-weight:800; font-size:18px; color:var(--amber); }
  .sidebar-logo .sub { font-size:10px; color:var(--text-dim); text-transform:uppercase; letter-spacing:2px; margin-top:4px; }
  .nav { padding:16px 0; flex:1; }
  .nav-label { font-size:9px; color:var(--text-dim); text-transform:uppercase; letter-spacing:2px; padding:8px 20px 6px; }
  .nav-item { display:flex; align-items:center; gap:10px; padding:10px 20px; font-size:12px; color:var(--text-mid); border-left:2px solid transparent; transition:all 0.2s; text-decoration:none; }
  .nav-item:hover { color:var(--text); background:var(--amber-glow); }
  .nav-item.active { color:var(--amber); border-left-color:var(--amber); background:var(--amber-glow); }
  .nav-item svg { width:14px; height:14px; flex-shrink:0; }
  .sidebar-user { padding:16px 20px; border-top:1px solid var(--border); display:flex; align-items:center; gap:10px; }
  .user-avatar { width:30px; height:30px; background:var(--amber); border-radius:6px; display:flex; align-items:center; justify-content:center; font-family:'Syne',sans-serif; font-weight:800; font-size:12px; color:#000; }
  .user-info .name { font-size:11px; }
  .user-info .role { font-size:9px; color:var(--amber); text-transform:uppercase; letter-spacing:1px; }
  .main { margin-left:220px; padding:32px; min-height:100vh; }
  .btn { display:inline-flex; align-items:center; gap:6px; padding:8px 16px; border-radius:var(--radius); font-family:'DM Mono',monospace; font-size:12px; cursor:pointer; border:none; transition:all 0.2s; text-decoration:none; }
  .btn svg { width:13px; height:13px; }
  .btn-primary { background:var(--amber); color:#000; font-weight:500; }
  .btn-primary:hover { background:#fbbf24; transform:translateY(-1px); }
  .btn-ghost { background:var(--surface2); color:var(--text-mid); border:1px solid var(--border); }
  .btn-ghost:hover { color:var(--text); }
  .btn-danger { background:rgba(239,68,68,0.1); color:var(--red); border:1px solid rgba(239,68,68,0.2); }
  .btn-danger:hover { background:rgba(239,68,68,0.2); }
  .panel { background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); overflow:hidden; }
  .panel-header { padding:18px 20px; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; }
  .panel-title { font-family:'Syne',sans-serif; font-weight:700; font-size:14px; }
  .form-group { margin-bottom:16px; }
  .form-label { display:block; font-size:10px; text-transform:uppercase; letter-spacing:1.5px; color:var(--text-dim); margin-bottom:6px; }
  .form-control { width:100%; background:var(--surface2); border:1px solid var(--border); border-radius:7px; padding:9px 12px; font-family:'DM Mono',monospace; font-size:12px; color:var(--text); outline:none; transition:border-color 0.2s; }
  .form-control:focus { border-color:var(--amber); }
  .form-control option { background:var(--surface2); }
  .alert { padding:12px 16px; border-radius:8px; font-size:12px; margin-bottom:20px; display:flex; align-items:center; gap:10px; }
  .alert-success { background:rgba(34,197,94,0.1); border:1px solid rgba(34,197,94,0.2); color:var(--green); }
  .alert-error { background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.2); color:var(--red); }
  ::-webkit-scrollbar { width:4px; } ::-webkit-scrollbar-thumb { background:var(--border); border-radius:2px; }
</style>
</head>
<body>

<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="brand">FerreControl</div>
    <div class="sub">Sistema de Inventario</div>
  </div>

  <nav class="nav">
    <div class="nav-label">Principal</div>

    <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
      Dashboard
    </a>

    <a href="{{ route('inventario.index') }}" class="nav-item {{ request()->routeIs('inventario.*') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z"/><path d="M16 3H8a2 2 0 00-2 2v2h12V5a2 2 0 00-2-2z"/></svg>
      Inventario
      @php $alertas = \App\Models\Producto::where('stock', '<=', config('app.stock_minimo'))->count(); @endphp
      @if($alertas > 0)
        <span style="margin-left:auto; background:var(--red); color:#fff; font-size:9px; font-weight:700; padding:1px 6px; border-radius:3px;">{{ $alertas }}</span>
      @endif
    </a>

      <a href="{{ route('ventas.index') }}" class="nav-item {{ request()->routeIs('ventas.*') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/></svg>
      Ventas
      @php $vencidos = \App\Models\Venta::where('tipo','credito')->where('estado_pago','pendiente')->where('fecha_limite_pago','<',now()->toDateString())->count(); @endphp
      @if($vencidos > 0)
        <span style="margin-left:auto; background:var(--red); color:#fff; font-size:9px; font-weight:700; padding:1px 6px; border-radius:3px;">{{ $vencidos }}</span>
      @endif
      </a>

    @if(auth()->user()->esAdmin())
      <a href="{{ route('usuarios.index') }}" class="nav-item {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
        Usuarios
      </a>
      <a href="{{ route('reportes.index') }}" class="nav-item {{ request()->routeIs('reportes.*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
        Reportes
      </a>
    <a href="{{ route('stock.historial') }}" class="nav-item {{ request()->routeIs('stock.*') ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
      Mov. Stock
  </a>
    @endif
  </nav>

 <div class="sidebar-user">
  <a href="{{ route('perfil.index') }}" style="display:flex; align-items:center; gap:10px; text-decoration:none; flex:1;">
    <div class="user-avatar">
      {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
    </div>
    <div class="user-info">
      <div class="name">{{ auth()->user()->name }}</div>
      <div class="role">{{ auth()->user()->esAdmin() ? 'Administrador' : 'Cajero' }}</div>
    </div>
  </a>
  <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" title="Cerrar sesión"
      style="background:none; border:none; cursor:pointer; color:var(--text-dim); font-size:16px; padding:4px;">
      ⏻
    </button>
  </form>
</div>
</aside>

<main class="main">
  @if(session('success'))
    <div class="alert alert-success">✓ {{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-error">✕ {{ session('error') }}</div>
  @endif

  @yield('contenido')
</main>

</body>
</html>