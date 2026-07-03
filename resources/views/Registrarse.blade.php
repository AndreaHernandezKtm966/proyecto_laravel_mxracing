@extends('prueba')

@push('styles')
<style>
    .register-page {
        min-height: calc(100vh - 70px);
        display: grid;
        grid-template-columns: 1fr 1fr;
        position: relative;
    }

    .register-imagen {
        position: relative;
        overflow: hidden;
    }

    .register-imagen img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: brightness(0.7);
    }

    .register-form-side {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 60px 40px;
        background: #0d0d0d;
        overflow-y: auto;
    }

    .register-form-side .form-wrapper {
        margin: 0;
        width: 100%;
        max-width: 400px;
    }

    .error-box {
        background: #2a0000;
        border: 1px solid var(--rojo);
        border-radius: 4px;
        padding: 12px 16px;
        margin-bottom: 20px;
        font-size: 0.85rem;
        color: #ff6b6b;
    }

    @media (max-width: 768px) {
        .register-page { grid-template-columns: 1fr; }
        .register-imagen { height: 250px; }
    }
</style>
@endpush

@section('content')

<div class="register-page">

    {{-- Lado izquierdo: Imagen --}}
    <div class="register-imagen">
        <img src="{{ asset('imagen/fondoCrear.png') }}" alt="MX Racing">
    </div>

    {{-- Lado derecho: Formulario --}}
    <div class="register-form-side">
        <div class="form-wrapper">
            <h2 class="form-title">Crear Cuenta</h2>

            @if ($errors->any())
                <div class="error-box">
                    @foreach ($errors->all() as $error)
                        <div>⚠ {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="/register">
                @csrf
                <div class="form-group">
                    <label>Nombre completo</label>
                    <input type="text" name="name" class="form-control"
                           placeholder="Tu nombre"
                           value="{{ old('name') }}" required>
                </div>
                <div class="form-group">
                    <label>Correo electrónico</label>
                    <input type="email" name="email" class="form-control"
                           placeholder="correo@ejemplo.com"
                           value="{{ old('email') }}" required>
                </div>
                <div class="form-group">
                    <label>Género</label>
                    <select name="genero" class="form-control" required>
                        <option value="" disabled selected>Selecciona...</option>
                        <option value="hombre" {{ old('genero') == 'hombre' ? 'selected' : '' }}>Hombre</option>
                        <option value="mujer" {{ old('genero') == 'mujer' ? 'selected' : '' }}>Mujer</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Contraseña</label>
                    <input type="password" name="password" class="form-control"
                           placeholder="••••••••" required>
                </div>
                <div class="form-group">
                    <label>Confirmar contraseña</label>
                    <input type="password" name="password_confirmation" class="form-control"
                           placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn-submit">Crear Cuenta</button>
                <p class="form-link">¿Ya tienes cuenta? <a href="/login">Inicia sesión</a></p>
            </form>
        </div>
    </div>

</div>

@endsection