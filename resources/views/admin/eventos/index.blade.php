@extends('layouts.admin')

@section('page-title', 'Eventos')

@section('content')
<style>
    .panel { background:#fff; border-radius:18px; padding:24px; box-shadow:0 10px 25px rgba(15,23,42,0.06); }
    .panel-head { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:18px; flex-wrap:wrap; }
    .panel-title { font-size:1.2rem; font-weight:700; }
    .btn-primary { display:inline-block; text-decoration:none; background:linear-gradient(90deg,#f43f5e 0%, #ef4444 100%); color:white; padding:10px 16px; border-radius:999px; font-weight:600; }
    table { width:100%; border-collapse:collapse; }
    th { background:#111827; color:white; padding:12px; text-align:left; }
    td { padding:12px; border-bottom:1px solid #e5e7eb; color:#374151; }
    tr:hover { background:#f9fafb; }
    .actions { display:flex; gap:8px; flex-wrap:wrap; }
    .btn-action { display:inline-block; padding:8px 12px; border-radius:8px; text-decoration:none; font-size:0.9rem; font-weight:600; }
    .btn-edit { background:#fef3c7; color:#92400e; }
    .btn-delete { background:#fee2e2; color:#b91c1c; }
    .badge { display:inline-block; padding:6px 10px; border-radius:999px; font-size:0.8rem; font-weight:600; color:white; }
    .badge-activo { background:#16a34a; }
    .badge-cancelado { background:#dc2626; }
    .badge-finalizado { background:#64748b; }
</style>

<div class="panel">
    <div class="panel-head">
        <div class="panel-title">🏍 Gestión de eventos</div>
        <a href="{{ route('admin.eventos.crear') }}" class="btn-primary">➕ Crear evento</a>
    </div>

    @if(session('success'))
        <div style="background:#dcfce7;color:#166534;padding:10px 12px;border-radius:10px;margin-bottom:14px;">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr><th>Nombre</th><th>Fecha</th><th>Lugar</th><th>Categoría</th><th>Estado</th><th>Acciones</th></tr>
        </thead>
        <tbody>
            @forelse($eventos as $evento)
                <tr>
                    <td>{{ $evento->nombre }}</td>
                    <td>{{ \Carbon\Carbon::parse($evento->fecha)->format('d/m/Y') }}</td>
                    <td>{{ $evento->lugar }}</td>
                    <td>{{ $evento->categoria ?? 'Sin categoría' }}</td>
                    <td><span class="badge badge-{{ $evento->estado ?? 'activo' }}">{{ ucfirst($evento->estado ?? 'activo') }}</span></td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.eventos.editar', $evento) }}" class="btn-action btn-edit">Editar</a>
                            <form action="{{ route('admin.eventos.eliminar', $evento) }}" method="POST" onsubmit="return confirm('¿Deseas eliminar este evento?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-delete">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">No hay eventos registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection