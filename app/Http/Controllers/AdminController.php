<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Inscripcion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsuarios = User::count();
        $totalEventos = Evento::count();
        $totalInscripciones = DB::table('inscripciones')->count();
        $totalCategorias = Evento::whereNotNull('categoria')
            ->where('categoria', '!=', '')
            ->distinct('categoria')
            ->count('categoria');
        $ultimosEventos = Evento::orderBy('fecha', 'desc')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalUsuarios',
            'totalEventos',
            'totalInscripciones',
            'totalCategorias',
            'ultimosEventos'
        ));
    }

    public function usuarios()
    {
        $usuarios = User::with('roles')->orderBy('created_at', 'desc')->get();
        return view('admin.usuarios', compact('usuarios'));
    }

    public function usuariosCrear()
    {
        $roles = Role::pluck('name')->toArray();
        return view('admin.usuarios-form', ['usuario' => null, 'roles' => $roles]);
    }

    public function usuariosGuardar(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')],
            'password' => 'required|string|min:8',
            'genero' => 'nullable|string|in:masculino,femenino,otro',
            'role' => 'required|string|exists:roles,name',
        ]);

        $usuario = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'genero' => $request->genero,
        ]);

        $usuario->syncRoles($request->role);

        return redirect()->route('admin.usuarios')->with('success', 'Usuario creado correctamente.');
    }

    public function usuariosEditar(User $usuario)
    {
        $roles = Role::pluck('name')->toArray();
        return view('admin.usuarios-form', compact('usuario', 'roles'));
    }

    public function usuariosActualizar(Request $request, User $usuario)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($usuario->id)],
            'password' => 'nullable|string|min:8',
            'genero' => 'nullable|string|in:masculino,femenino,otro',
            'role' => 'required|string|exists:roles,name',
        ]);

        $datos = [
            'name' => $request->name,
            'email' => $request->email,
            'genero' => $request->genero,
        ];

        if ($request->filled('password')) {
            $datos['password'] = Hash::make($request->password);
        }

        $usuario->update($datos);
        $usuario->syncRoles($request->role);

        return redirect()->route('admin.usuarios')->with('success', 'Usuario actualizado correctamente.');
    }

    public function usuariosEliminar(User $usuario)
    {
        if (auth()->id() === $usuario->id) {
            return redirect()->route('admin.usuarios')->with('error', 'No puedes eliminar tu propio usuario.');
        }

        $usuario->delete();
        return redirect()->route('admin.usuarios')->with('success', 'Usuario eliminado correctamente.');
    }

    public function eventos()
    {
        $eventos = Evento::orderBy('fecha', 'desc')->get();
        return view('admin.eventos.index', compact('eventos'));
    }

    public function eventosCrear()
    {
        return view('admin.eventos.form', ['evento' => null]);
    }

    public function eventosGuardar(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'fecha' => 'required|date',
            'lugar' => 'nullable|string|max:255',
            'categoria' => 'nullable|string|max:100',
            'estado' => 'required|in:activo,cancelado,finalizado',
            'descripcion' => 'nullable|string',
        ]);

        Evento::create($request->all());
        return redirect()->route('admin.eventos')->with('success', 'Evento creado correctamente.');
    }

    public function eventosEditar(Evento $evento)
    {
        return view('admin.eventos.form', compact('evento'));
    }

    public function eventosActualizar(Request $request, Evento $evento)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'fecha' => 'required|date',
            'lugar' => 'nullable|string|max:255',
            'categoria' => 'nullable|string|max:100',
            'estado' => 'required|in:activo,cancelado,finalizado',
            'descripcion' => 'nullable|string',
        ]);

        $evento->update($request->all());
        return redirect()->route('admin.eventos')->with('success', 'Evento actualizado correctamente.');
    }

    public function eventosEliminar(Evento $evento)
    {
        $evento->delete();
        return redirect()->route('admin.eventos')->with('success', 'Evento eliminado correctamente.');
    }

    public function reservas()
    {
        $reservas = Inscripcion::with(['evento', 'user'])->orderBy('created_at', 'desc')->get();
        return view('admin.reservas.index', compact('reservas'));
    }

    public function reservasCrear()
    {
        $eventos = Evento::orderBy('fecha', 'desc')->get();
        return view('admin.reservas.form', ['reserva' => null, 'eventos' => $eventos]);
    }

    public function reservasGuardar(Request $request)
    {
        $request->validate([
            'evento_id' => 'required|exists:eventos,id',
            'user_id' => 'nullable|exists:users,id',
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
            'categoria_piloto' => 'required|string|max:100',
            'numero_moto' => 'required|string|max:50',
        ]);

        Inscripcion::create($request->all());
        return redirect()->route('admin.reservas')->with('success', 'Reserva creada correctamente.');
    }

    public function reservasEditar(Inscripcion $reserva)
    {
        $eventos = Evento::orderBy('fecha', 'desc')->get();
        return view('admin.reservas.form', compact('reserva', 'eventos'));
    }

    public function reservasActualizar(Request $request, Inscripcion $reserva)
    {
        $request->validate([
            'evento_id' => 'required|exists:eventos,id',
            'user_id' => 'nullable|exists:users,id',
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
            'categoria_piloto' => 'required|string|max:100',
            'numero_moto' => 'required|string|max:50',
        ]);

        $reserva->update($request->all());
        return redirect()->route('admin.reservas')->with('success', 'Reserva actualizada correctamente.');
    }

    public function reservasEliminar(Inscripcion $reserva)
    {
        $reserva->delete();
        return redirect()->route('admin.reservas')->with('success', 'Reserva eliminada correctamente.');
    }
}
