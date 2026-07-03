<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page-title', 'Administrador') - MX Racing</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family:'Inter',sans-serif;
            background:#f4f7fb;
            color:#111827;
            display:flex;
            min-height:100vh;
        }
        .sidebar {
            width:260px;
            background:linear-gradient(180deg, #0f172a 0%, #111827 100%);
            color:#fff;
            position:fixed;
            height:100%;
            border-right:1px solid rgba(255,255,255,0.06);
        }
        .logo {
            padding:24px 20px;
            font-family:'Bebas Neue',sans-serif;
            font-size:2rem;
            color:#f43f5e;
            text-align:center;
            border-bottom:1px solid rgba(255,255,255,0.08);
            letter-spacing:1px;
        }
        .sidebar a {
            display:block;
            padding:14px 20px;
            color:#e5e7eb;
            text-decoration:none;
            transition:0.2s ease;
            margin:6px 12px;
            border-radius:10px;
        }
        .sidebar a:hover, .sidebar a.active {
            background:linear-gradient(90deg, #f43f5e 0%, #ef4444 100%);
            color:white;
        }
        .contenido { margin-left:260px; width:100%; }
        .header {
            background:white;
            padding:20px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 8px 24px rgba(15,23,42,0.06);
        }
        .main { padding:30px; }
        .logout {
            background:#f43f5e;
            color:white;
            border:none;
            padding:10px 16px;
            cursor:pointer;
            border-radius:999px;
            font-weight:600;
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="sidebar">
    <div class="logo">MX RACING</div>
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">🏠 Dashboard</a>
    <a href="{{ route('admin.usuarios') }}" class="{{ request()->routeIs('admin.usuarios*') ? 'active' : '' }}">👥 Usuarios</a>
    <a href="{{ route('admin.eventos') }}" class="{{ request()->routeIs('admin.eventos*') ? 'active' : '' }}">🏍 Eventos</a>
    <a href="{{ route('admin.reservas') }}" class="{{ request()->routeIs('admin.reservas*') ? 'active' : '' }}">📝 Reservas</a>
</div>
<div class="contenido">
    <div class="header">
        <h2>@yield('page-title')</h2>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="logout">Cerrar sesión</button>
        </form>
    </div>
    <div class="main">
        @yield('content')
    </div>
</div>
</body>
</html>