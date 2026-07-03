<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventos — MX Racing</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; background:#111; color:#fff; }
        .header { background:#1a1a1a; padding:20px 40px; display:flex; justify-content:space-between; align-items:center; border-bottom:3px solid #e63946; }
        .logo { font-family:'Bebas Neue',sans-serif; font-size:2rem; letter-spacing:3px; color:#e63946; }
        .container { max-width:1100px; margin:0 auto; padding:40px 20px; }
        h1 { font-family:'Bebas Neue',sans-serif; font-size:2.5rem; letter-spacing:3px; margin-bottom:32px; }
        .grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(300px,1fr)); gap:24px; }
        .card { background:#1e1e1e; border-radius:12px; overflow:hidden; border-top:4px solid #e63946; transition:transform 0.2s; }
        .card:hover { transform:translateY(-4px); }
        .card-body { padding:24px; }
        .card-tag { background:#e63946; color:#fff; font-size:0.72rem; padding:3px 10px; border-radius:20px; text-transform:uppercase; letter-spacing:1px; display:inline-block; margin-bottom:12px; }
        .card-title { font-family:'Bebas Neue',sans-serif; font-size:1.4rem; letter-spacing:2px; margin-bottom:8px; }
        .card-meta { font-size:0.85rem; color:#aaa; margin-bottom:6px; }
        .card-desc { font-size:0.88rem; color:#888; margin-bottom:20px; line-height:1.5; }
        .btn { display:inline-block; background:#e63946; color:#fff; padding:10px 22px; border-radius:6px; text-decoration:none; font-size:0.9rem; font-weight:600; }
        .btn:hover { background:#c1121f; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">🏁 MX Racing</div>
        <a href="/" style="color:#aaa; text-decoration:none; font-size:0.9rem;">← Volver al sitio</a>
    </div>
    <div class="container">
        <h1>📅 Próximos Eventos</h1>
        <div class="grid">
            @forelse($eventos as $evento)
            <div class="card">
                <div class="card-body">
                    <span class="card-tag">{{ $evento->categoria }}</span>
                    <div class="card-title">{{ $evento->nombre }}</div>
                    <div class="card-meta">📍 {{ $evento->lugar }}</div>
                    <div class="card-meta">🗓️ {{ \Carbon\Carbon::parse($evento->fecha)->format('d \d\e F, Y') }}</div>
                    <div class="card-desc">{{ Str::limit($evento->descripcion, 100) }}</div>
                    <a href="{{ route('eventos.show', $evento) }}" class="btn">Ver e Inscribirse</a>
                </div>
            </div>
            @empty
            <p style="color:#666;">No hay eventos disponibles por ahora.</p>
            @endforelse
        </div>
    </div>
</body>
</html>