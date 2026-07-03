@extends('layouts.admin')

@section('page-title', 'Usuarios')

@section('content')
<style>
    .panel { background:#fff; border-radius:18px; padding:24px; box-shadow:0 10px 25px rgba(15,23,42,0.06); }
    .panel-head { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:18px; flex-wrap:wrap; }
    .panel-title { font-size:1.2rem; font-weight:700; }
    .btn-primary { display:inline-block; text-decoration:none; background:linear-gradient(90deg,#f43f5e 0%, #ef4444 100%); color:white; padding:10px 16px; border-radius:999px; font-weight:600; }
    .btn-secondary { display:inline-block; text-decoration:none; background:#e5e7eb; color:#111827; padding:10px 14px; border-radius:999px; font-weight:600; }
    .badge-role { display:inline-block; padding:5px 10px; border-radius:999px; background:#eef2ff; color:#4338ca; font-size:0.8rem; font-weight:600; }
    table { width:100%; border-collapse:collapse; }
    th { background:#111827; color:white; padding:12px; text-align:left; }
    td { padding:12px; border-bottom:1px solid #e5e7eb; color:#374151; }
    tr:hover { background:#f9fafb; }
    .actions { display:flex; gap:8px; flex-wrap:wrap; }
    .btn-action { display:inline-block; padding:8px 12px; border-radius:8px; text-decoration:none; font-size:0.9rem; font-weight:600; }
    .btn-edit { background:#fef3c7; color:#92400e; }
    .btn-delete { background:#fee2e2; color:#b91c1c; }
</style>

<div class="panel">
    <div class="panel-head">
        <div class="panel-title">👥 Gestión de usuarios</div>
        <a href="{{ route('admin.usuarios.crear') }}" class="btn-primary">➕ Crear usuario</a>
    </div>

    @if(session('success'))
        <div style="background:#dcfce7;color:#166534;padding:10px 12px;border-radius:10px;margin-bottom:14px;">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div style="background:#fee2e2;color:#991b1b;padding:10px 12px;border-radius:10px;margin-bottom:14px;">{{ session('error') }}</div>
    @endif

    @if($usuarios->isEmpty())
        <p>No hay usuarios registrados aún.</p>
    @else
        <table>
            <thead>
                <tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Rol</th><th>Género</th><th>Registro</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @foreach($usuarios as $usuario)
                    <tr>
                        <td>#{{ $usuario->id }}</td>
                        <td>{{ $usuario->name }}</td>
                        <td>{{ $usuario->email }}</td>
                        <td><span class="badge-role">{{ $usuario->getRoleNames()->first() ?? 'Sin rol' }}</span></td>
                        <td>{{ $usuario->genero ?? 'No especificado' }}</td>
                        <td>{{ $usuario->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.usuarios.editar', $usuario) }}" class="btn-action btn-edit">Editar</a>
                                <form action="{{ route('admin.usuarios.eliminar', $usuario) }}" method="POST" onsubmit="return confirm('¿Deseas eliminar este usuario?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
