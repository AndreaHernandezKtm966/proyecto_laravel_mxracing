@extends('prueba')

@push('styles')
<style>
    .login-page {
        min-height: calc(100vh - 70px);
        display: grid;
        grid-template-columns: 1fr 1fr;
        position: relative;
    }

    .login-imagen {
        position: relative;
        overflow: hidden;
    }

    .login-imagen img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: brightness(0.7);
    }

    .login-form-side {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 60px 40px;
        background: #0d0d0d;
    }

    .login-form-side .form-wrapper {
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
        .login-page { grid-template-columns: 1fr; }
        .login-imagen { height: 250px; }
    }
</style>
@endpush

@section('content')

<div class="login-page">

    {{-- Lado izquierdo: Imagen --}}
    <div class="login-imagen">
        <img src="{{ asset('imagen/fondo.png') }}" alt="MX Racing">
    </div>

    {{-- Lado derecho: Formulario --}}
    <div class="login-form-side">
        <div class="form-wrapper">
            <h2 class="form-title">Iniciar Sesión</h2>

            @if ($errors->any())
                <div class="error-box">
                    @foreach ($errors->all() as $error)
                        <div>⚠ {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="/login">
                @csrf
                <div class="form-group">
                    <label>Correo electrónico</label>
                    <input type="email" name="email" class="form-control"
                           placeholder="correo@ejemplo.com"
                           value="{{ old('email') }}" required>
                </div>
                <div class="form-group">
                    <label>Contraseña</label>
                    <input type="password" name="password" class="form-control"
                           placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn-submit">Entrar</button>
                <p class="form-link">
                    ¿No tienes cuenta? <a href="/register">Regístrate aquí</a>
                </p>
            </form>
        </div>
    </div>

</div>

@endsection