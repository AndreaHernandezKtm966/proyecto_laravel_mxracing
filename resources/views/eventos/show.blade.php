<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $evento->nombre }} — MX Racing</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; background:#111; color:#fff; }
        .header { background:#1a1a1a; padding:20px 40px; display:flex; justify-content:space-between; align-items:center; border-bottom:3px solid #e63946; }
        .logo { font-family:'Bebas Neue',sans-serif; font-size:2rem; letter-spacing:3px; color:#e63946; }
        .container { max-width:800px; margin:0 auto; padding:40px 20px; }
        .tag { background:#e63946; color:#fff; font-size:0.72rem; padding:3px 10px; border-radius:20px; text-transform:uppercase; letter-spacing:1px; display:inline-block; margin-bottom:16px; }
        h1 { font-family:'Bebas Neue',sans-serif; font-size:2.8rem; letter-spacing:3px; margin-bottom:16px; }
        .meta { font-size:0.9rem; color:#aaa; margin-bottom:8px; }
        .desc { color:#bbb; line-height:1.7; margin:24px 0 40px; font-size:0.95rem; }
        .form-box { background:#1e1e1e; padding:32px; border-radius:12px; border-top:4px solid #e63946; }
        .form-box h2 { font-family:'Bebas Neue',sans-serif; font-size:1.6rem; letter-spacing:2px; margin-bottom:24px; }
        .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
        label { color:#aaa; font-size:0.8rem; text-transform:uppercase; letter-spacing:1px; display:block; margin-bottom:6px; }
        input, select { background:#111; border:1px solid #333; color:#fff; padding:10px 14px; border-radius:6px; width:100%; font-size:0.9rem; }
        input:focus, select:focus { outline:none; border-color:#e63946; }
        .full { grid-column:1/-1; }
        .btn { background:#e63946; color:#fff; padding:12px 28px; border:none; border-radius:6px; cursor:pointer; font-size:1rem; font-weight:600; margin-top:8px; }
        .btn:hover { background:#c1121f; }
        .success { background:#1a3a1a; border:1px solid #2d6a2d; color:#6fcf6f; padding:14px 20px; border-radius:8px; margin-bottom:24px; }
        .errors { background:#3a1a1a; border:1px solid #6a2d2d; color:#f87171; padding:14px 20px; border-radius:8px; margin-bottom:24px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">🏁 MX Racing</div>
        <a href="{{ route('eventos.index') }}" style="color:#aaa; text-decoration:none; font-size:0.9rem;">← Ver todos los eventos</a>
    </div>
    <div class="container">
        <span class="tag">{{ $evento->categoria }}</span>
        <h1>{{ $evento->nombre }}</h1>
        <div class="meta">📍 {{ $evento->lugar }}</div>
        <div class="meta">🗓️ {{ \Carbon\Carbon::parse($evento->fecha)->format('d \d\e F, Y') }}</div>
        <div class="desc">{{ $evento->descripcion }}</div>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="errors">
                @foreach($errors->all() as $e) <div>• {{ $e }}</div> @endforeach
            </div>
        @endif

        <div class="form-box">
            <h2>📋 Formulario de Inscripción</h2>
            <form method="POST" action="{{ route('eventos.inscribir', $evento) }}">
                @csrf
                <div class="form-grid">
                    <div>
                        <label>Nombre *</label>
                        <input type="text" name="nombre" value="{{ old('nombre') }}" required>
                    </div>
                    <div>
                        <label>Apellido *</label>
                        <input type="text" name="apellido" value="{{ old('apellido') }}" required>
                    </div>
                    <div>
                        <label>Teléfono *</label>
                        <input type="text" name="telefono" value="{{ old('telefono') }}" required>
                    </div>
                    <div>
                        <label>Número de Moto *</label>
                        <input type="text" name="numero_moto" value="{{ old('numero_moto') }}" required>
                    </div>
                    <div class="full">
                        <label>Categoría del Piloto *</label>
                        <select name="categoria_piloto" required>
                            <option value="">— Selecciona tu categoría —</option>
                            <option value="MX1" {{ old('categoria_piloto')=='MX1'?'selected':'' }}>MX1 — Élite</option>
                            <option value="MX2" {{ old('categoria_piloto')=='MX2'?'selected':'' }}>MX2 — Pro Am</option>
                            <option value="Junior" {{ old('categoria_piloto')=='Junior'?'selected':'' }}>Junior (15-17 años)</option>
                            <option value="Mini" {{ old('categoria_piloto')=='Mini'?'selected':'' }}>Mini (12-14 años)</option>
                            <option value="Veteranos" {{ old('categoria_piloto')=='Veteranos'?'selected':'' }}>Veteranos (+40)</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn">🏁 Inscribirme al Evento</button>
            </form>
        </div>
    </div>
</body>
</html>