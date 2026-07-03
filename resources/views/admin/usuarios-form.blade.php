@extends('layouts.admin')

@section('page-title', $usuario ? 'Editar usuario' : 'Crear usuario')

@section('content')
<style>
    .panel { background:#fff; border-radius:18px; padding:24px; box-shadow:0 10px 25px rgba(15,23,42,0.06); }
    .panel-title { font-size:1.2rem; font-weight:700; margin-bottom:18px; }
    .grid { display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:16px; }
    .field { display:flex; flex-direction:column; gap:6px; }
    .field.full { grid-column:1 / -1; }
    label { font-weight:600; color:#374151; }
    input, select, textarea { border:1px solid #d1d5db; border-radius:10px; padding:10px 12px; font-size:0.95rem; }
    textarea { min-height:110px; resize:vertical; }
    .btn-row { display:flex; gap:10px; margin-top:16px; flex-wrap:wrap; }
    .btn-submit { background:linear-gradient(90deg,#f43f5e 0%, #ef4444 100%); color:white; border:none; padding:10px 16px; border-radius:999px; font-weight:600; cursor:pointer; }
    .btn-back { background:#e5e7eb; color:#111827; text-decoration:none; padding:10px 16px; border-radius:999px; font-weight:600; }
    .alert { background:#fee2e2; color:#991b1b; padding:10px 12px; border-radius:10px; margin-bottom:14px; }
</style>

<div class="panel">
    <div class="panel-title">{{ $usuario ? 'Editar información del usuario' : 'Crear nuevo usuario' }}</div>

    @if($errors->any())
        <div class="alert">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $usuario ? route('admin.usuarios.actualizar', $usuario) : route('admin.usuarios.guardar') }}">
        @csrf
        @if($usuario)
            @method('PUT')
        @endif
        <div class="grid">
            <div class="field">
                <label for="name">Nombre completo</label>
                <input type="text" id="name" name="name" value="{{ old('name', $usuario->name ?? '') }}" required>
            </div>
            <div class="field">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" value="{{ old('email', $usuario->email ?? '') }}" required>
            </div>
            <div class="field">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" {{ $usuario ? '' : 'required' }}>
                @if($usuario)
                    <small style="color:#64748b;">Déjala en blanco si no deseas cambiarla.</small>
                @endif
            </div>
            <div class="field">
                <label for="genero">Género</label>
                <select id="genero" name="genero">
                    <option value="">Selecciona una opción</option>
                    <option value="masculino" {{ old('genero', $usuario->genero ?? '') == 'masculino' ? 'selected' : '' }}>Masculino</option>
                    <option value="femenino" {{ old('genero', $usuario->genero ?? '') == 'femenino' ? 'selected' : '' }}>Femenino</option>
                    <option value="otro" {{ old('genero', $usuario->genero ?? '') == 'otro' ? 'selected' : '' }}>Otro</option>
                </select>
            </div>
            <div class="field full">
                <label for="role">Rol</label>
                <select id="role" name="role" required>
                    <option value="">Selecciona un rol</option>
                    @foreach($roles as $role)
                        <option value="{{ $role }}" {{ old('role', $usuario ? $usuario->getRoleNames()->first() : '') == $role ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="btn-row">
            <button type="submit" class="btn-submit">Guardar</button>
            <a href="{{ route('admin.usuarios') }}" class="btn-back">Volver</a>
        </div>
    </form>
</div>
@endsection
