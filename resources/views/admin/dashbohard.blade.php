@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
<div>
    <h2 style="font-family:'Bebas Neue',sans-serif; font-size:2rem; letter-spacing:2px; margin-bottom:8px;">
        @if(auth()->user()->genero === 'mujer')
            ¡Bienvenida, {{ auth()->user()->name }}! 👑
        @else
            ¡Bienvenido, {{ auth()->user()->name }}! 👑
        @endif
    </h2>
    <p style="color:#666; margin-bottom:32px;">Panel de administración MX Racing</p>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-card-num">0</div>
            <div class="stat-card-label">Usuarios</div>
        </div>
        <div class="stat-card">
            <div class="stat-card-num">0</div>
            <div class="stat-card-label">Eventos</div>
        </div>
        <div class="stat-card">
            <div class="stat-card-num">0</div>
            <div class="stat-card-label">Pilotos</div>
        </div>
        <div class="stat-card">
            <div class="stat-card-num">0</div>
            <div class="stat-card-label">Categorías</div>
        </div>
    </div>
</div>
@endsection