<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Evento;

class AdminController extends Controller
{
    // ── DASHBOARD ─────────────────────────────────────────
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    // ── USUARIOS ──────────────────────────────────────────
    public function usuarios()
    {
        $usuarios = User::orderBy('created_at', 'desc')->get();
        return view('admin.usuarios', compact('usuarios'));
    }

    // ── EVENTOS ───────────────────────────────────────────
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
            'nombre'      => 'required|string|max:255',
            'fecha'       => 'required|date',
            'lugar'       => 'nullable|string|max:255',
            'categoria'   => 'nullable|string|max:100',
            'estado'      => 'required|in:activo,cancelado,finalizado',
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
            'nombre'      => 'required|string|max:255',
            'fecha'       => 'required|date',
            'lugar'       => 'nullable|string|max:255',
            'categoria'   => 'nullable|string|max:100',
            'estado'      => 'required|in:activo,cancelado,finalizado',
            'descripcion' => 'nullable|string',
        ]);

        $evento->update($request->all());
        return redirect()->route('admin.eventos')->with('success', 'Evento actualizado.');
    }

    public function eventosEliminar(Evento $evento)
    {
        $evento->delete();
        return redirect()->route('admin.eventos')->with('success', 'Evento eliminado.');
    }
}
