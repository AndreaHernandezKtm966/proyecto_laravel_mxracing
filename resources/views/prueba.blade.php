<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MX Racing</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@400;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --rojo: #e8000d;
            --negro: #0a0a0a;
            --gris: #111111;
            --gris2: #1c1c1c;
            --blanco: #f0f0f0;
        }

        body {
            background: var(--negro);
            color: var(--blanco);
            font-family: 'Barlow', sans-serif;
        }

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

        .logo {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2rem;
            color: var(--rojo);
            letter-spacing: 3px;
            text-decoration: none;
        }

        .nav-links { display: flex; gap: 12px; align-items: center; }

        .btn {
            padding: 10px 22px;
            border: none;
            text-decoration: none;
            font-family: 'Barlow', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            border-radius: 3px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-login {
            background: transparent;
            color: var(--blanco);
            border: 1.5px solid #444;
        }
        .btn-login:hover { border-color: var(--rojo); color: var(--rojo); }

        .btn-register {
            background: var(--rojo);
            color: white;
        }
        .btn-register:hover { background: #c0000b; transform: translateY(-1px); }

        .section { padding: 80px; }
        .section-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.5rem;
            letter-spacing: 3px;
            margin-bottom: 8px;
        }
        .section-line {
            width: 50px; height: 3px;
            background: var(--rojo);
            margin-bottom: 40px;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }

        .card {
            background: var(--gris2);
            border-radius: 6px;
            overflow: hidden;
            border: 1px solid #222;
            transition: transform 0.2s, border-color 0.2s;
        }
        .card:hover { transform: translateY(-4px); border-color: var(--rojo); }

        .card-img {
            width: 100%; height: 180px;
            object-fit: cover;
            filter: saturate(0.7);
            transition: filter 0.3s;
        }
        .card:hover .card-img { filter: saturate(1); }

        .card-body { padding: 20px; }
        .card-tag {
            font-size: 0.7rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--rojo);
            margin-bottom: 8px;
        }
        .card-title { font-family: 'Bebas Neue', sans-serif; font-size: 1.4rem; letter-spacing: 1px; }
        .card-text { font-size: 0.9rem; color: #888; margin-top: 8px; line-height: 1.5; }

        .eventos-list { display: flex; flex-direction: column; gap: 12px; }
        .evento-item {
            background: var(--gris2);
            border: 1px solid #222;
            border-left: 3px solid var(--rojo);
            padding: 20px 24px;
            display: flex;
            align-items: center;
            gap: 24px;
            border-radius: 4px;
            transition: background 0.2s;
        }
        .evento-item:hover { background: #222; }
        .evento-fecha {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2rem;
            color: var(--rojo);
            line-height: 1;
            min-width: 60px;
            text-align: center;
        }
        .evento-fecha span { display: block; font-size: 0.75rem; color: #777; font-family: 'Barlow', sans-serif; letter-spacing: 2px; text-transform: uppercase; }
        .evento-info h3 { font-family: 'Bebas Neue', sans-serif; font-size: 1.3rem; letter-spacing: 1px; }
        .evento-info p { font-size: 0.85rem; color: #777; margin-top: 4px; }

        .stats-bar {
            background: var(--rojo);
            padding: 40px 80px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            text-align: center;
        }
        .stat-num { font-family: 'Bebas Neue', sans-serif; font-size: 3rem; line-height: 1; }
        .stat-label { font-size: 0.8rem; letter-spacing: 2px; text-transform: uppercase; opacity: 0.8; margin-top: 4px; }

        .form-wrapper {
            max-width: 440px;
            margin: 60px auto;
            background: var(--gris2);
            border: 1px solid #222;
            border-top: 3px solid var(--rojo);
            border-radius: 6px;
            padding: 40px;
        }
        .form-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2rem;
            letter-spacing: 2px;
            margin-bottom: 24px;
        }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 0.8rem; letter-spacing: 2px; text-transform: uppercase; color: #888; margin-bottom: 8px; }
        .form-control {
            width: 100%;
            padding: 12px 16px;
            background: #111;
            border: 1px solid #333;
            border-radius: 3px;
            color: white;
            font-family: 'Barlow', sans-serif;
            font-size: 0.95rem;
            transition: border-color 0.2s;
        }
        .form-control:focus { outline: none; border-color: var(--rojo); }
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: var(--rojo);
            color: white;
            border: none;
            border-radius: 3px;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.2rem;
            letter-spacing: 2px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-submit:hover { background: #c0000b; }
        .form-link { text-align: center; margin-top: 16px; font-size: 0.85rem; color: #666; }
        .form-link a { color: var(--rojo); text-decoration: none; }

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
        footer .logo { font-size: 1.3rem; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .navbar { padding: 0 24px; }
            .section { padding: 60px 30px; }
            .stats-bar { grid-template-columns: repeat(2, 1fr); padding: 40px 30px; }
            footer { flex-direction: column; gap: 12px; text-align: center; padding: 30px; }
        }
    </style>

    @stack('styles')
</head>
<body>

    <nav class="navbar">
        <a href="/" class="logo">MX RACING</a>
        <div class="nav-links">
            <a href="/login" class="btn btn-login">Iniciar Sesión</a>
            <a href="/register" class="btn btn-register">Registrarse</a>
        </div>
    </nav>

    @yield('content')

    <footer>
        <span class="logo">MX RACING</span>
        <span>© 2026 MX Racing. Todos los derechos reservados.</span>
    </footer>

</body>
</html>