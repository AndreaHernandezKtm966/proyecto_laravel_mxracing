<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $evento->nombre }} — MX Racing</title>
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

        .evento-detail-container {
            min-height: calc(100vh - 70px);
            background: linear-gradient(135deg, #0a0a0a 0%, #1a0000 100%);
        }

        .evento-header-bg {
            background: linear-gradient(135deg, #e8000d 0%, #8b0007 100%);
            padding: 60px 40px;
            text-align: center;
            color: white;
        }

        .evento-header-bg h1 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(2rem, 6vw, 3.5rem);
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .evento-details {
            max-width: 1200px;
            margin: -40px auto 0;
            padding: 0 40px;
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 40px;
        }

        .evento-info-box {
            background: #1c1c1c;
            border: 1px solid #333;
            border-radius: 8px;
            padding: 40px;
            margin-bottom: 30px;
        }

        .evento-info-row {
            display: flex;
            gap: 20px;
            margin-bottom: 24px;
            padding-bottom: 24px;
            border-bottom: 1px solid #333;
        }

        .evento-info-row:last-child {
            margin-bottom: 0;
            border-bottom: none;
        }

        .info-icon { font-size: 1.8rem; min-width: 40px; }

        .info-content h3 {
            color: #e8000d;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 0.9rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .info-content p { font-size: 1.1rem; line-height: 1.6; }

        .evento-descripcion {
            background: #1c1c1c;
            border: 1px solid #333;
            border-radius: 8px;
            padding: 40px;
            margin-bottom: 30px;
            line-height: 1.8;
            font-size: 1rem;
        }

        .sidebar {
            position: sticky;
            top: 100px;
            height: fit-content;
        }

        .inscription-card {
            background: #1c1c1c;
            border: 1px solid #e8000d;
            border-radius: 8px;
            padding: 30px;
            margin-bottom: 20px;
        }

        .inscription-card h3 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.3rem;
            letter-spacing: 1px;
            margin-bottom: 20px;
            color: #e8000d;
        }

        .form-group { margin-bottom: 16px; }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #999;
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            background: #111;
            border: 1px solid #333;
            border-radius: 4px;
            color: white;
            font-family: 'Barlow', sans-serif;
            font-size: 0.95rem;
            transition: border-color 0.2s;
        }

        .form-control:focus { outline: none; border-color: #e8000d; }

        .btn-inscribirse {
            width: 100%;
            padding: 14px;
            background: #e8000d;
            color: white;
            border: none;
            border-radius: 4px;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1rem;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
        }

        .btn-inscribirse:hover {
            background: #b80009;
            transform: scale(1.02);
        }

        .success-message {
            background: #1d4d2d;
            border: 1px solid #4ade80;
            border-radius: 8px;
            padding: 16px;
            color: #4ade80;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-pdf {
            flex: 1;
            padding: 10px 16px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            text-align: center;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-pdf:hover { background: #bb2d3b; }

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

        @media (max-width: 768px) {
            .evento-details { grid-template-columns: 1fr; }
            .sidebar { position: static; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="/" class="logo">MX RACING</a>
    <div style="display: flex; gap: 20px; align-items: center;">
        <a href="{{ route('eventos.index') }}" style="color: #999; text-decoration: none;">← Volver a Eventos</a>
    </div>
</nav>

<div class="evento-detail-container">
    <div class="evento-header-bg">
        <h1>{{ $evento->nombre }}</h1>
        <p style="color: rgba(255,255,255,0.8); font-size: 1.05rem;">{{ $evento->categoria }}</p>
    </div>

    <div class="evento-details">
        <div>
            @if(session('success'))
                <div class="success-message">
                    <span>✅ {{ session('success') }}</span>
                    <a href="{{ route('inscripciones.pdf', $evento->id) }}" class="btn-pdf">📄 PDF</a>
                </div>
            @endif

            <div class="evento-info-box">
                <div class="evento-info-row">
                    <div class="info-icon">📅</div>
                    <div class="info-content">
                        <h3>Fecha del Evento</h3>
                        <p>{{ \Carbon\Carbon::parse($evento->fecha)->format('d \d\e F \d\e Y') }}</p>
                    </div>
                </div>

                <div class="evento-info-row">
                    <div class="info-icon">📍</div>
                    <div class="info-content">
                        <h3>Ubicación</h3>
                        <p>{{ $evento->lugar }}</p>
                    </div>
                </div>

                <div class="evento-info-row">
                    <div class="info-icon">🏆</div>
                    <div class="info-content">
                        <h3>Categoría</h3>
                        <p>{{ $evento->categoria }}</p>
                    </div>
                </div>

                <div class="evento-info-row">
                    <div class="info-icon">⚡</div>
                    <div class="info-content">
                        <h3>Estado</h3>
                        <p style="text-transform: uppercase; color: #4ade80; font-weight: bold;">{{ $evento->estado }}</p>
                    </div>
                </div>
            </div>

            <div class="evento-descripcion">
                <h2 style="font-family: 'Bebas Neue', sans-serif; font-size: 1.4rem; letter-spacing: 1px; margin-bottom: 16px;">
                    Sobre el Evento
                </h2>
                {{ $evento->descripcion }}
            </div>
        </div>

        <div class="sidebar">
            @if($evento->estado === 'activo')
                <form method="POST" action="{{ route('eventos.inscribir', $evento) }}" class="inscription-card">
                    @csrf
                    <h3>🏍️ Inscribirse</h3>

                    <div class="form-group">
                        <label>Nombre</label>
                        <input type="text" name="nombre" class="form-control" 
                               value="{{ auth()->user()->name ?? old('nombre') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Apellido</label>
                        <input type="text" name="apellido" class="form-control" placeholder="Tu apellido" value="{{ old('apellido') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Teléfono</label>
                        <input type="tel" name="telefono" class="form-control" placeholder="300 123 4567" value="{{ old('telefono') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Categoría de Piloto</label>
                        <select name="categoria_piloto" class="form-control" required>
                            <option value="">-- Selecciona --</option>
                            <option value="MX1" {{ old('categoria_piloto') == 'MX1' ? 'selected' : '' }}>MX1 — Pro</option>
                            <option value="MX2" {{ old('categoria_piloto') == 'MX2' ? 'selected' : '' }}>MX2 — Amateur</option>
                            <option value="MX Junior" {{ old('categoria_piloto') == 'MX Junior' ? 'selected' : '' }}>MX Junior</option>
                            <option value="Enduro" {{ old('categoria_piloto') == 'Enduro' ? 'selected' : '' }}>Enduro</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Número de Moto</label>
                        <input type="text" name="numero_moto" class="form-control" placeholder="00" value="{{ old('numero_moto') }}" required>
                    </div>

                    <button type="submit" class="btn-inscribirse">
                        ✅ CONFIRMAR INSCRIPCIÓN
                    </button>
                </form>
            @else
                <div style="background: #2a2a2a; border-radius: 8px; padding: 30px; text-align: center; color: #999;">
                    <p style="margin-bottom: 8px;">Este evento ya finalizó</p>
                    <p style="font-size: 0.9rem;">Regresa a los eventos activos</p>
                </div>
            @endif
        </div>
    </div>
</div>

<footer>
    <span class="logo">MX RACING</span>
    <span>© 2026 MX Racing. Todos los derechos reservados.</span>
</footer>

</body>
</html>