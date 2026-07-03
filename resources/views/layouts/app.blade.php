<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MX Racing</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@400;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root { --rojo: #e8000d; --negro: #0a0a0a; --gris2: #1c1c1c; --blanco: #f0f0f0; }
        body { background: var(--negro); color: var(--blanco); font-family: 'Barlow', sans-serif; }

        .navbar {
            background: rgba(0,0,0,0.95);
            border-bottom: 2px solid var(--rojo);
            padding: 0 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 70px;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .logo { font-family: 'Bebas Neue', sans-serif; font-size: 2rem; color: var(--rojo); letter-spacing: 3px; text-decoration: none; }
        .nav-links { display: flex; gap: 12px; align-items: center; }
        .btn { padding: 10px 22px; border: none; text-decoration: none; font-family: 'Barlow', sans-serif; font-weight: 600; font-size: 0.9rem; letter-spacing: 1px; text-transform: uppercase; border-radius: 3px; cursor: pointer; transition: all 0.2s; }
        .btn-outline { background: transparent; color: var(--blanco); border: 1.5px solid #444; }
        .btn-outline:hover { border-color: var(--rojo); color: var(--rojo); }
        .btn-red { background: var(--rojo); color: white; }
        .btn-red:hover { background: #c0000b; }

        footer {
            background: #050505;
            border-top: 1px solid #1a1a1a;
            padding: 30px 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #555;
            font-size: 0.85rem;
        }
        .footer-logo { font-family: 'Bebas Neue', sans-serif; font-size: 1.5rem; color: var(--rojo); letter-spacing: 3px; }

        @keyframes fadeUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    </style>
    @stack('styles')
</head>
<body>

    <nav class="navbar">
        <a href="/" class="logo">MX RACING</a>
        <div class="nav-links">
            <span style="color:#666; font-size:0.85rem;">
                Hola, <strong style="color:white;">{{ auth()->user()->name }}</strong>
            </span>
            <form method="POST" action="/logout" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-outline">Cerrar Sesión</button>
            </form>
        </div>
    </nav>

    @yield('content')

    <footer>
        <span class="footer-logo">MX RACING</span>
        <span>© 2026 MX Racing. Todos los derechos reservados.</span>
    </footer>

</body>
</html>