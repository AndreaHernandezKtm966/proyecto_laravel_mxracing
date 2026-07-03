@extends('layouts.admin')

@section('page-title', $evento ? 'Editar evento' : 'Crear evento')

@section('content')
<style>
    .panel { background:#fff; border-radius:18px; padding:24px; box-shadow:0 10px 25px rgba(15,23,42,0.06); }
    .panel-title { font-size:1.2rem; font-weight:700; margin-bottom:18px; }
    .grid { display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:16px; }
    .field { display:flex; flex-direction:column; gap:6px; }
    .field.full { grid-column:1 / -1; }
    label { font-weight:600; color:#374151; }
    input, select, textarea { border:1px solid #d1d5db; border-radius:10px; padding:10px 12px; font-size:0.95rem; }
    textarea { min-height:120px; resize:vertical; }
    .btn-row { display:flex; gap:10px; margin-top:16px; flex-wrap:wrap; }
    .btn-submit { background:linear-gradient(90deg,#f43f5e 0%, #ef4444 100%); color:white; border:none; padding:10px 16px; border-radius:999px; font-weight:600; cursor:pointer; }
    .btn-back { background:#e5e7eb; color:#111827; text-decoration:none; padding:10px 16px; border-radius:999px; font-weight:600; }
    .alert { background:#fee2e2; color:#991b1b; padding:10px 12px; border-radius:10px; margin-bottom:14px; }
</style>

<div class="panel">
    <div class="panel-title">{{ $evento ? 'Editar evento' : 'Crear nuevo evento' }}</div>

    @if($errors->any())
        <div class="alert">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $evento ? route('admin.eventos.actualizar', $evento) : route('admin.eventos.guardar') }}">
        @csrf
        @if($evento)
            @method('PUT')
        @endif
        <div class="grid">
            <div class="field full">
                <label for="nombre">Nombre del evento</label>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $evento->nombre ?? '') }}" required>
            </div>
            <div class="field">
                <label for="fecha">Fecha</label>
                <input type="date" id="fecha" name="fecha" value="{{ old('fecha', optional($evento)->fecha ? \Carbon\Carbon::parse($evento->fecha)->format('Y-m-d') : '') }}" required>
            </div>
            <div class="field">
                <label for="lugar">Lugar</label>
                <input type="text" id="lugar" name="lugar" value="{{ old('lugar', $evento->lugar ?? '') }}">
            </div>
            <div class="field">
                <label for="categoria">Categoría</label>
                <input type="text" id="categoria" name="categoria" value="{{ old('categoria', $evento->categoria ?? '') }}">
            </div>
            <div class="field">
                <label for="estado">Estado</label>
                <select id="estado" name="estado" required>
                    <option value="activo" {{ old('estado', $evento->estado ?? '') == 'activo' ? 'selected' : '' }}>Activo</option>
                    <option value="cancelado" {{ old('estado', $evento->estado ?? '') == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                    <option value="finalizado" {{ old('estado', $evento->estado ?? '') == 'finalizado' ? 'selected' : '' }}>Finalizado</option>
                </select>
            </div>
            <div class="field full">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion">{{ old('descripcion', $evento->descripcion ?? '') }}</textarea>
            </div>
        </div>
        <div class="btn-row">
            <button type="submit" class="btn-submit">Guardar</button>
            <a href="{{ route('admin.eventos') }}" class="btn-back">Volver</a>
        </div>
    </form>
</div>
@endsection
