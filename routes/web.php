<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\ReporteController;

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
Route::get('/admin/usuarios/crear', [AdminController::class, 'usuariosCrear'])->name('admin.usuarios.crear');
Route::post('/admin/usuarios', [AdminController::class, 'usuariosGuardar'])->name('admin.usuarios.guardar');
Route::get('/admin/usuarios/{usuario}/editar', [AdminController::class, 'usuariosEditar'])->name('admin.usuarios.editar');
Route::put('/admin/usuarios/{usuario}', [AdminController::class, 'usuariosActualizar'])->name('admin.usuarios.actualizar');
Route::delete('/admin/usuarios/{usuario}', [AdminController::class, 'usuariosEliminar'])->name('admin.usuarios.eliminar');

// Eventos admin
Route::get('/admin/eventos', [AdminController::class, 'eventos'])->name('admin.eventos');
Route::get('/admin/eventos/crear', [AdminController::class, 'eventosCrear'])->name('admin.eventos.crear');
Route::post('/admin/eventos', [AdminController::class, 'eventosGuardar'])->name('admin.eventos.guardar');
Route::get('/admin/eventos/{evento}/editar', [AdminController::class, 'eventosEditar'])->name('admin.eventos.editar');
Route::put('/admin/eventos/{evento}', [AdminController::class, 'eventosActualizar'])->name('admin.eventos.actualizar');
Route::delete('/admin/eventos/{evento}', [AdminController::class, 'eventosEliminar'])->name('admin.eventos.eliminar');

// Reservas admin
Route::get('/admin/reservas', [AdminController::class, 'reservas'])->name('admin.reservas');
Route::get('/admin/reservas/crear', [AdminController::class, 'reservasCrear'])->name('admin.reservas.crear');
Route::post('/admin/reservas', [AdminController::class, 'reservasGuardar'])->name('admin.reservas.guardar');
Route::get('/admin/reservas/{reserva}/editar', [AdminController::class, 'reservasEditar'])->name('admin.reservas.editar');
Route::put('/admin/reservas/{reserva}', [AdminController::class, 'reservasActualizar'])->name('admin.reservas.actualizar');
Route::delete('/admin/reservas/{reserva}', [AdminController::class, 'reservasEliminar'])->name('admin.reservas.eliminar');

// Eventos públicos
Route::get('/eventos', [EventoController::class, 'index'])->name('eventos.index');
Route::get('/eventos/{evento}', [EventoController::class, 'show'])->name('eventos.show');
Route::post('/eventos/{evento}/inscribir', [EventoController::class, 'inscribir'])->name('eventos.inscribir');
Route::get('/inscripciones/{evento}/pdf', [EventoController::class, 'descargaPDF'])->middleware('auth')->name('inscripciones.pdf');

Route::get('/admin/reporte/usuarios', [ReporteController::class, 'usuariosPDF'])
    ->name('admin.reporte.usuarios');

Route::get('/admin/reporte/usuarios/excel', [ReporteController::class, 'usuariosExcel'])
    ->name('admin.reporte.usuarios.excel');