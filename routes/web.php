<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EventoController;

Route::get('/', function () {
    return view('welcome');
});

// Login
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Registro
Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard admin
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
    ->middleware(['auth', 'role:admin'])->name('admin.dashboard');

// Dashboard user
Route::get('/user/dashboard', function () {
    return view('user.dashboard');
})->middleware(['auth', 'role:user']);

// Usuarios
Route::get('/admin/usuarios', [AdminController::class, 'usuarios'])->name('admin.usuarios');

// Eventos admin
Route::get('/admin/eventos', [AdminController::class, 'eventos'])->name('admin.eventos');
Route::get('/admin/eventos/crear', [AdminController::class, 'eventosCrear'])->name('admin.eventos.crear');
Route::post('/admin/eventos', [AdminController::class, 'eventosGuardar'])->name('admin.eventos.guardar');
Route::get('/admin/eventos/{evento}/editar', [AdminController::class, 'eventosEditar'])->name('admin.eventos.editar');
Route::put('/admin/eventos/{evento}', [AdminController::class, 'eventosActualizar'])->name('admin.eventos.actualizar');
Route::delete('/admin/eventos/{evento}', [AdminController::class, 'eventosEliminar'])->name('admin.eventos.eliminar');

// Eventos públicos
Route::get('/eventos', [EventoController::class, 'index'])->name('eventos.index');
Route::get('/eventos/{evento}', [EventoController::class, 'show'])->name('eventos.show');
Route::post('/eventos/{evento}/inscribir', [EventoController::class, 'inscribir'])->name('eventos.inscribir');