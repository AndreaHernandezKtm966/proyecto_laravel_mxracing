<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventos — MX Racing</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@400;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root { --rojo: #e8000d; --negro: #0a0a0a; --blanco: #f0f0f0; }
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

        .btn-login { background: transparent; color: var(--blanco); border: 1.5px solid #444; }
        .btn-login:hover { border-color: var(--rojo); color: var(--rojo); }

        .btn-register { background: var(--rojo); color: white; }
        .btn-register:hover { background: #c0000b; }

        .eventos-container {
            min-height: calc(100vh - 70px);
            padding: 60px 40px;
        }

        .eventos-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .eventos-header h1 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 3rem;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .eventos-header p {
            color: #999;
            font-size: 1.05rem;
        }

        .eventos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 28px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .evento-card {
            background: #1c1c1c;
            border: 1px solid #333;
            border-radius: 8px;
            overflow: hidden;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
        }

        .evento-card:hover {
            transform: translateY(-8px);
            border-color: #e8000d;
            box-shadow: 0 12px 30px rgba(232, 0, 13, 0.15);
        }

        .evento-header {
            background: linear-gradient(135deg, #e8000d 0%, #8b0007 100%);
            padding: 20px;
            color: white;
        }

        .evento-fecha {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.5rem;
            line-height: 1;
            margin-bottom: 8px;
        }

        .evento-body {
            padding: 24px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .evento-titulo {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.6rem;
            letter-spacing: 1px;
            margin-bottom: 12px;
            line-height: 1.2;
        }

        .evento-info {
            color: #999;
            font-size: 0.9rem;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .evento-descripcion {
            color: #bbb;
            font-size: 0.9rem;
            margin: 16px 0;
            line-height: 1.5;
            flex: 1;
        }

        .evento-footer {
            display: flex;
            gap: 12px;
            margin-top: auto;
        }

        .btn-evento {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 4px;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 0.95rem;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            text-align: center;
        }

        .btn-ver {
            background: #e8000d;
            color: white;
        }

        .btn-ver:hover {
            background: #b80009;
            transform: scale(1.02);
        }

        .estado-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .estado-activo {
            background: #1d4d2d;
            color: #4ade80;
        }

        .estado-finalizado {
            background: #3d3d3d;
            color: #999;
        }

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
    </style>
</head>
<body>

<nav class="navbar">
    <a href="/" class="logo">MX RACING</a>
    <div class="nav-links">
        @if(auth()->check())
            <span style="color:#999; font-size:0.9rem;">
                Hola, <strong style="color:white;">{{ auth()->user()->name }}</strong>
            </span>
            <a href="{{ auth()->user()->hasRole('admin') ? route('admin.dashboard') : '/user/dashboard' }}" class="btn btn-login">Mi Panel</a>
            <form method="POST" action="/logout" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-register">Cerrar Sesión</button>
            </form>
        @else
            <a href="/login" class="btn btn-login">Iniciar Sesión</a>
            <a href="/register" class="btn btn-register">Registrarse</a>
        @endif
    </div>
</nav>

<div class="eventos-container">
    <div class="eventos-header">
        <h1>🏍️ EVENTOS MX RACING</h1>
        <p>Selecciona un evento y regístrate para correr con nosotros</p>
    </div>

    @if($eventos->isEmpty())
        <div style="text-align: center; padding: 80px 40px; color: #999;">
            <div style="font-size: 4rem; margin-bottom: 20px;">📭</div>
            <h2 style="font-family: 'Bebas Neue', sans-serif; font-size: 1.8rem; color: white; margin-bottom: 12px;">No hay eventos disponibles</h2>
            <p>Regresa en otro momento para ver nuevos eventos</p>
        </div>
    @else
        <div class="eventos-grid">
            @foreach($eventos as $evento)
                <div class="evento-card">
                    <div class="evento-header">
                        <div class="evento-fecha">
                            {{ \Carbon\Carbon::parse($evento->fecha)->format('d') }}
                        </div>
                        <div style="font-size: 0.85rem; letter-spacing: 1px;">
                            {{ \Carbon\Carbon::parse($evento->fecha)->format('M Y') }}
                        </div>
                    </div>

                    <div class="evento-body">
                        <span class="estado-badge {{ $evento->estado === 'activo' ? 'estado-activo' : 'estado-finalizado' }}">
                            {{ strtoupper($evento->estado) }}
                        </span>

                        <h3 class="evento-titulo">{{ $evento->nombre }}</h3>

                        <div class="evento-info">
                            📍 <span>{{ $evento->lugar }}</span>
                        </div>

                        <div class="evento-info">
                            🏆 <span>{{ $evento->categoria }}</span>
                        </div>

                        <p class="evento-descripcion">{{ $evento->descripcion }}</p>

                        @if($evento->estado === 'activo')
                            <div class="evento-footer">
                                <a href="{{ route('eventos.show', $evento) }}" class="btn-evento btn-ver">
                                    Ver Detalles
                                </a>
                            </div>
                        @else
                            <div style="padding: 12px; background: #2a2a2a; border-radius: 4px; text-align: center; color: #888;">
                                Evento {{ strtolower($evento->estado) }}
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<footer>
    <span class="logo">MX RACING</span>
    <span>© 2026 MX Racing. Todos los derechos reservados.</span>
</footer>

</body>
</html>
</body>
</html>