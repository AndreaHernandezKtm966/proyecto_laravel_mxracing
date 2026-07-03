<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MX Racing</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
</head>
<body>

    {{-- NAVBAR --}}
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

    {{-- HERO CON VIDEO PANTALLA COMPLETA --}}
    <section class="hero">
        <video class="hero-video" autoplay muted loop playsinline>
            <source src="{{ asset('video/video.mp4') }}" type="video/mp4">
        </video>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <p class="hero-tag">⚡ Temporada 2026</p>
            <h1 class="hero-title">
                VIVE EL<br>
                <span>MOTOCROSS</span><br>
                AL LÍMITE
            </h1>
            <p class="hero-sub">
                Carreras de alto rendimiento, pilotos de élite y la adrenalina más pura del deporte sobre ruedas.
            </p>
            <div class="hero-cta">
                <a href="/register" class="btn-hero btn-hero-primary">Únete Ahora</a>
                <a href="/eventos" class="btn-hero btn-hero-secondary">Ver Eventos</a>
            </div>
        </div>
        <div class="scroll-indicator">scroll</div>
    </section>

    {{-- CONTENIDO --}}
    <div class="page-content">

        {{-- STATS --}}
        <div class="stats-bar">
            <div><div class="stat-num">48</div><div class="stat-label">Pilotos</div></div>
            <div><div class="stat-num">12</div><div class="stat-label">Eventos</div></div>
            <div><div class="stat-num">6</div><div class="stat-label">Pistas</div></div>
            <div><div class="stat-num">3</div><div class="stat-label">Categorías</div></div>
        </div>

        {{-- CATEGORÍAS --}}
        <section class="section">
            <h2 class="section-title">CATEGORÍAS</h2>
            <div class="section-line"></div>
            <div class="cards-grid">
                <div class="card">
                    <img class="card-img" src="https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?w=600" alt="MX1">
                    <div class="card-body">
                        <div class="card-tag">Élite</div>
                        <div class="card-title">MX1 — Pro</div>
                        <p class="card-text">La categoría más competitiva. Pilotos profesionales con motos de 450cc.</p>
                    </div>
                </div>
                <div class="card">
                    <img class="card-img" src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=600" alt="MX2">
                    <div class="card-body">
                        <div class="card-tag">Amateur</div>
                        <div class="card-title">MX2 — Amateur</div>
                        <p class="card-text">Para pilotos en desarrollo. Motos de 250cc y mucha emoción garantizada.</p>
                    </div>
                </div>
                <div class="card">
                    <img class="card-img" src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600" alt="Junior">
                    <div class="card-body">
                        <div class="card-tag">Junior</div>
                        <div class="card-title">MX Junior</div>
                        <p class="card-text">La cantera del motocross. Jóvenes promesas desde los 12 años.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- PRÓXIMOS EVENTOS --}}
        <section class="section" id="eventos" style="background:#0d0d0d;">
            <h2 class="section-title">PRÓXIMOS EVENTOS</h2>
            <div class="section-line"></div>
            <div class="eventos-list">
                <div class="evento-item">
                    <div class="evento-fecha">14<span>JUN</span></div>
                    <div class="evento-info">
                        <h3>Gran Prix Apertura — Bogotá</h3>
                        <p>📍 Pista El Dorado · Categorías MX1 y MX2</p>
                    </div>
                </div>
                <div class="evento-item">
                    <div class="evento-fecha">28<span>JUN</span></div>
                    <div class="evento-info">
                        <h3>Enduro Night Race — Medellín</h3>
                        <p>📍 Circuito Andes · Carrera nocturna especial</p>
                    </div>
                </div>
                <div class="evento-item">
                    <div class="evento-fecha">12<span>JUL</span></div>
                    <div class="evento-info">
                        <h3>Copa Junior Nacional</h3>
                        <p>📍 Pista La Sabana · Solo categoría Junior</p>
                    </div>
                </div>
                <div class="evento-item">
                    <div class="evento-fecha">26<span>JUL</span></div>
                    <div class="evento-info">
                        <h3>Campeonato Nacional MX — Final</h3>
                        <p>📍 Autódromo de Tocancipá · Todas las categorías</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- FOOTER --}}
        <footer>
            <span class="footer-logo">MX RACING</span>
            <span>© 2026 MX Racing. Todos los derechos reservados.</span>
        </footer>

    </div>

</body>
</html>