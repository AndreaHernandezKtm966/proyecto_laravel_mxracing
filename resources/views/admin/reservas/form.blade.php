@extends('layouts.admin')

@section('page-title', $reserva ? 'Editar reserva' : 'Crear reserva')

@section('content')
<style>
    .panel { background:#fff; border-radius:18px; padding:24px; box-shadow:0 10px 25px rgba(15,23,42,0.06); }
    .panel-title { font-size:1.2rem; font-weight:700; margin-bottom:18px; }
    .grid { display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:16px; }
    .field { display:flex; flex-direction:column; gap:6px; }
    .field.full { grid-column:1 / -1; }
    label { font-weight:600; color:#374151; }
    input, select { border:1px solid #d1d5db; border-radius:10px; padding:10px 12px; font-size:0.95rem; }
    .btn-row { display:flex; gap:10px; margin-top:16px; flex-wrap:wrap; }
    .btn-submit { background:linear-gradient(90deg,#f43f5e 0%, #ef4444 100%); color:white; border:none; padding:10px 16px; border-radius:999px; font-weight:600; cursor:pointer; }
    .btn-back { background:#e5e7eb; color:#111827; text-decoration:none; padding:10px 16px; border-radius:999px; font-weight:600; }
    .alert { background:#fee2e2; color:#991b1b; padding:10px 12px; border-radius:10px; margin-bottom:14px; }
</style>

<div class="panel">
    <div class="panel-title">{{ $reserva ? 'Editar reserva' : 'Registrar nueva reserva' }}</div>

    @if($errors->any())
        <div class="alert">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $reserva ? route('admin.reservas.actualizar', $reserva) : route('admin.reservas.guardar') }}">
        @csrf
        @if($reserva)
            @method('PUT')
        @endif
        <div class="grid">
            <div class="field full">
                <label for="evento_id">Evento</label>
                <select id="evento_id" name="evento_id" required>
                    <option value="">Selecciona un evento</option>
                    @foreach($eventos as $evento)
                        <option value="{{ $evento->id }}" {{ old('evento_id', $reserva->evento_id ?? '') == $evento->id ? 'selected' : '' }}>{{ $evento->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $reserva->nombre ?? '') }}" required>
            </div>
            <div class="field">
                <label for="apellido">Apellido</label>
                <input type="text" id="apellido" name="apellido" value="{{ old('apellido', $reserva->apellido ?? '') }}" required>
            </div>
            <div class="field">
                <label for="telefono">Teléfono</label>
                <input type="text" id="telefono" name="telefono" value="{{ old('telefono', $reserva->telefono ?? '') }}" required>
            </div>
            <div class="field">
                <label for="numero_moto">Número de moto</label>
                <input type="text" id="numero_moto" name="numero_moto" value="{{ old('numero_moto', $reserva->numero_moto ?? '') }}" required>
            </div>
            <div class="field full">
                <label for="categoria_piloto">Categoría del piloto</label>
                <select id="categoria_piloto" name="categoria_piloto" required>
                    <option value="">Selecciona una categoría</option>
                    <option value="MX1" {{ old('categoria_piloto', $reserva->categoria_piloto ?? '') == 'MX1' ? 'selected' : '' }}>MX1</option>
                    <option value="MX2" {{ old('categoria_piloto', $reserva->categoria_piloto ?? '') == 'MX2' ? 'selected' : '' }}>MX2</option>
                    <option value="Junior" {{ old('categoria_piloto', $reserva->categoria_piloto ?? '') == 'Junior' ? 'selected' : '' }}>Junior</option>
                    <option value="Mini" {{ old('categoria_piloto', $reserva->categoria_piloto ?? '') == 'Mini' ? 'selected' : '' }}>Mini</option>
                    <option value="Veteranos" {{ old('categoria_piloto', $reserva->categoria_piloto ?? '') == 'Veteranos' ? 'selected' : '' }}>Veteranos</option>
                </select>
            </div>
        </div>
        <div class="btn-row">
            <button type="submit" class="btn-submit">Guardar</button>
            <a href="{{ route('admin.reservas') }}" class="btn-back">Volver</a>
        </div>
    </form>
</div>
@endsection
