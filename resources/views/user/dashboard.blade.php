@extends('prueba')

@section('content')

<style>
    .user-hero {
        min-height: calc(100vh - 70px);
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        background: radial-gradient(ellipse at center, #1a0000 0%, #0a0a0a 70%);
        padding: 40px;
    }
    .user-box { animation: fadeUp 0.7s ease both; }
    .user-emoji { font-size: 4rem; margin-bottom: 20px; }
    .user-saludo {
        font-size: 1rem;
        letter-spacing: 4px;
        text-transform: uppercase;
        color: var(--rojo);
        margin-bottom: 12px;
    }
    .user-nombre {
        font-family: 'Bebas Neue', sans-serif;
        font-size: clamp(3rem, 8vw, 6rem);
        line-height: 1;
        color: white;
    }
    .user-sub {
        color: #999;
        margin-top: 16px;
        font-size: 0.95rem;
        letter-spacing: 1px;
    }
    .user-actions {
        margin-top: 40px;
        display: flex;
        gap: 14px;
        justify-content: center;
        flex-wrap: wrap;
    }
    .btn-dash {
        padding: 14px 32px;
        font-family: 'Bebas Neue', sans-serif;
        font-size: 0.95rem;
        letter-spacing: 2px;
        border-radius: 3px;
        text-decoration: none;
        transition: all 0.3s;
        cursor: pointer;
        border: none;
        text-transform: uppercase;
    }
    .btn-dash-primary { background: var(--rojo); color: white; }
    .btn-dash-primary:hover { background: #c0000b; transform: translateY(-3px); box-shadow: 0 8px 16px rgba(232, 0, 13, 0.3); }
    .btn-dash-outline { background: transparent; color: white; border: 1.5px solid #666; }
    .btn-dash-outline:hover { border-color: var(--rojo); color: var(--rojo); }
    
    .user-info {
        background: rgba(232, 0, 13, 0.1);
        border-left: 3px solid var(--rojo);
        padding: 12px 20px;
        margin-top: 28px;
        border-radius: 4px;
        font-size: 0.9rem;
        color: #999;
    }
</style>

<div class="user-hero">
    <div class="user-box">
        <div class="user-emoji">🏍️</div>

        @if(auth()->user()->genero === 'mujer')
            <div class="user-saludo">¡Bienvenida de vuelta!</div>
        @else
            <div class="user-saludo">¡Bienvenido de vuelta!</div>
        @endif

        <div class="user-nombre">{{ auth()->user()->name }}</div>
        <div class="user-sub">Eres parte de la familia MX Racing</div>

        <div class="user-actions">
            <a href="/eventos" class="btn-dash btn-dash-primary">🏍 Ver Eventos</a>
            <a href="/" class="btn-dash btn-dash-outline">🏠 Inicio</a>
        </div>
        
        <div class="user-info">
            📧 {{ auth()->user()->email }} · Género: {{ ucfirst(auth()->user()->genero) }}
        </div>
    </div>
</div>

@endsection