@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
<style>
    .hero-card { background: linear-gradient(135deg, #111827 0%, #1f2937 100%); color:white; border-radius:22px; padding:28px; box-shadow:0 16px 40px rgba(15,23,42,0.16); margin-bottom:24px; }
    .hero-title { font-family:'Bebas Neue',sans-serif; font-size:2.2rem; letter-spacing:1.8px; margin-bottom:8px; }
    .hero-text { color:#d1d5db; max-width:650px; line-height:1.6; }
    .stats-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:18px; margin-bottom:24px; }
    .stat-card { background:#fff; border-radius:18px; padding:20px; box-shadow:0 10px 25px rgba(15,23,42,0.06); border-top:4px solid #f43f5e; }
    .stat-icon { font-size:1.8rem; margin-bottom:8px; }
    .stat-card-num { font-size:2rem; font-weight:700; color:#111827; margin-bottom:4px; }
    .stat-card-label { color:#64748b; font-size:0.95rem; }
    .report-box, .table-box { background:#fff; border-radius:18px; padding:22px; box-shadow:0 10px 25px rgba(15,23,42,0.06); margin-bottom:24px; }
    .report-box { display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap; }
    .report-title { font-size:1.2rem; font-weight:700; margin-bottom:8px; }
    .report-text { color:#64748b; line-height:1.6; }
    .report-actions { display:flex; gap:10px; flex-wrap:wrap; }
    .btn-report { display:inline-block; text-decoration:none; padding:11px 16px; border-radius:999px; color:white; font-weight:600; transition:0.2s; }
    .btn-report:hover { transform:translateY(-2px); }
    .btn-excel { background:linear-gradient(90deg,#16a34a 0%, #15803d 100%); }
    .table-title { font-size:1.1rem; font-weight:700; margin-bottom:16px; }
    table { width:100%; border-collapse:collapse; }
    th { background:#f43f5e; color:white; padding:12px; text-align:left; }
    td { padding:12px; border-bottom:1px solid #e5e7eb; color:#374151; }
    tr:hover { background:#f9fafb; }
    .estado { padding:6px 10px; border-radius:999px; font-size:0.8rem; font-weight:600; color:white; }
    .activo { background:#16a34a; }
    .cancelado { background:#dc2626; }
    .finalizado { background:#64748b; }
</style>

<div class="hero-card">
    <div class="hero-title">
        @if(auth()->user()->genero == 'femenino') Bienvenida {{ auth()->user()->name }} @else Bienvenido {{ auth()->user()->name }} @endif
    </div>
    <p class="hero-text">Gestiona usuarios, eventos, reservas y reportes desde un panel moderno y profesional para mantener el control de MX Racing.</p>
</div>

<div class="stats-grid">
    <div class="stat-card"><div class="stat-icon">👥</div><div class="stat-card-num">{{ $totalUsuarios }}</div><div class="stat-card-label">Usuarios registrados</div></div>
    <div class="stat-card"><div class="stat-icon">🏍</div><div class="stat-card-num">{{ $totalEventos }}</div><div class="stat-card-label">Eventos activos</div></div>
    <div class="stat-card"><div class="stat-icon">📝</div><div class="stat-card-num">{{ $totalInscripciones }}</div><div class="stat-card-label">Reservas confirmadas</div></div>
    <div class="stat-card"><div class="stat-icon">🏁</div><div class="stat-card-num">{{ $totalCategorias }}</div><div class="stat-card-label">Categorías disponibles</div></div>
</div>

<div class="report-box">
    <div>
        <div class="report-title">📊 Centro de reportes</div>
        <p class="report-text">Descarga reportes profesionales para revisar usuarios y actividad del sistema con un formato impecable.</p>
    </div>
    <div class="report-actions">
        <a href="{{ route('admin.reporte.usuarios.excel') }}" class="btn-report btn-excel">📊 Exportar Excel</a>
    </div>
</div>

<div class="table-box">
    <div class="table-title">🏍 Últimos eventos</div>
    <table>
        <thead>
            <tr><th>Evento</th><th>Fecha</th><th>Lugar</th><th>Estado</th></tr>
        </thead>
        <tbody>
            @forelse($ultimosEventos as $evento)
                <tr>
                    <td>{{ $evento->nombre }}</td>
                    <td>{{ \Carbon\Carbon::parse($evento->fecha)->format('d/m/Y') }}</td>
                    <td>{{ $evento->lugar }}</td>
                    <td><span class="estado {{ strtolower($evento->estado ?? 'activo') }}">{{ ucfirst($evento->estado ?? 'activo') }}</span></td>
                </tr>
            @empty
                <tr><td colspan="4">No hay eventos registrados aún.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection