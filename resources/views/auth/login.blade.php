<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FerreControl – Iniciar Sesión</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  :root {
    --bg:#0f0e0c; --surface:#1a1915; --surface2:#242219;
    --border:#2e2c26; --amber:#f59e0b; --amber-dim:#92600a;
    --amber-glow:rgba(245,158,11,0.12); --red:#ef4444;
    --text:#e8e4d9; --text-dim:#7a7668; --text-mid:#a8a296;
  }
  * { margin:0; padding:0; box-sizing:border-box; }
  body {
    font-family:'DM Mono',monospace;
    background:var(--bg); color:var(--text);
    min-height:100vh; display:flex;
    align-items:center; justify-content:center;
  }
  /* Patrón de fondo */
  body::before {
    content:'';
    position:fixed; inset:0;
    background-image: radial-gradient(circle at 20% 50%, rgba(245,158,11,0.04) 0%, transparent 50%),
                      radial-gradient(circle at 80% 20%, rgba(245,158,11,0.03) 0%, transparent 40%);
    pointer-events:none;
  }
  .login-wrap {
    width:100%; max-width:400px;
    padding:20px;
    animation: fadeIn 0.4s ease;
  }
  @keyframes fadeIn {
    from { opacity:0; transform:translateY(16px); }
    to   { opacity:1; transform:translateY(0); }
  }
  .login-logo {
    text-align:center; margin-bottom:32px;
  }
  .login-logo .brand {
    font-family:'Syne',sans-serif; font-weight:800;
    font-size:28px; color:var(--amber); letter-spacing:-1px;
  }
  .login-logo .sub {
    font-size:11px; color:var(--text-dim);
    text-transform:uppercase; letter-spacing:2px; margin-top:6px;
  }
  .login-card {
    background:var(--surface);
    border:1px solid var(--border);
    border-radius:14px; padding:32px;
  }
  .login-title {
    font-family:'Syne',sans-serif; font-weight:700;
    font-size:18px; margin-bottom:24px;
    padding-bottom:16px; border-bottom:1px solid var(--border);
  }
  .form-group { margin-bottom:16px; }
  .form-label {
    display:block; font-size:10px;
    text-transform:uppercase; letter-spacing:1.5px;
    color:var(--text-dim); margin-bottom:6px;
  }
  .form-control {
    width:100%; background:var(--surface2);
    border:1px solid var(--border); border-radius:7px;
    padding:10px 14px; font-family:'DM Mono',monospace;
    font-size:13px; color:var(--text); outline:none;
    transition:border-color 0.2s;
  }
  .form-control:focus { border-color:var(--amber); }
  .btn-login {
    width:100%; padding:11px;
    background:var(--amber); color:#000;
    border:none; border-radius:8px;
    font-family:'Syne',sans-serif; font-weight:700;
    font-size:14px; cursor:pointer;
    transition:all 0.2s; margin-top:8px;
  }
  .btn-login:hover { background:#fbbf24; transform:translateY(-1px); }
  .error-msg {
    background:rgba(239,68,68,0.1);
    border:1px solid rgba(239,68,68,0.2);
    color:var(--red); border-radius:7px;
    padding:10px 14px; font-size:11px;
    margin-bottom:16px;
  }
  .hint {
    margin-top:20px; padding:12px 14px;
    background:var(--surface2); border:1px solid var(--border);
    border-radius:7px; font-size:10px; color:var(--text-dim);
    line-height:1.8;
  }
  .hint span { color:var(--amber); }
</style>
</head>
<body>
<div class="login-wrap">
  <div class="login-logo">
    <div class="brand">FerreControl</div>
    <div class="sub">Sistema de Inventario</div>
  </div>

  <div class="login-card">
    <div class="login-title">Iniciar Sesión</div>

    {{-- Errores de validación --}}
    @if($errors->any())
      <div class="error-msg">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf
      <div class="form-group">
        <label class="form-label">Correo electrónico</label>
        <input type="email" name="email" class="form-control"
          value="{{ old('email') }}"
          placeholder="admin@ferreteria.com"
          autofocus required>
      </div>
      <div class="form-group">
        <label class="form-label">Contraseña</label>
        <input type="password" name="password" class="form-control"
          placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn-login">Entrar al Sistema</button>
    </form>

    <div class="hint">
      <span>Usuario:</span> admin@ferreteria.com<br>
      <span>Contraseña:</span> admin123
    </div>
  </div>
</div>
</body>
</html>