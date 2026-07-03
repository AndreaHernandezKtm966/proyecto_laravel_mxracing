<?php

namespace App\Http\Controllers;

use App\Mail\ReservaConfirmadaMail;
use App\Models\Evento;
use App\Models\Inscripcion;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EventoController extends Controller
{
    public function index()
    {
        $eventos = Evento::where('estado', 'activo')->orderBy('fecha')->get();
        return view('eventos.index', compact('eventos'));
    }

    public function show(Evento $evento)
    {
        return view('eventos.show', compact('evento'));
    }

    public function inscribir(Request $request, Evento $evento)
    {
        $request->validate([
            'nombre'           => 'required|string|max:100',
            'apellido'         => 'required|string|max:100',
            'telefono'         => 'required|string|max:20',
            'categoria_piloto' => 'required|string|max:50',
            'numero_moto'      => 'required|string|max:10',
        ]);

        $inscripcion = Inscripcion::create([
            'user_id'          => auth()->user()->id ?? null,
            'evento_id'        => $evento->id,
            'nombre'           => $request->nombre,
            'apellido'         => $request->apellido,
            'telefono'         => $request->telefono,
            'categoria_piloto' => $request->categoria_piloto,
            'numero_moto'      => $request->numero_moto,
        ]);

        $recipient = auth()->check() ? auth()->user()->email : config('mail.from.address');

        try {
            Mail::to($recipient)->send(new ReservaConfirmadaMail($inscripcion, $evento));
        } catch (\Throwable $e) {
            Log::warning('No se pudo enviar el correo de confirmación de reserva', [
                'inscripcion_id' => $inscripcion->id,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()->route('eventos.show', $evento)
                         ->with('success', '¡Inscripción exitosa! Descarga tu confirmación.');
    }

    public function descargaPDF(Evento $evento)
    {
        $inscripcion = Inscripcion::where('evento_id', $evento->id)
                                   ->where('user_id', auth()->user()->id ?? null)
                                   ->latest()
                                   ->first();

        if (!$inscripcion) {
            return redirect()->back()->with('error', 'No se encontró la inscripción');
        }

        $pdf = Pdf::loadView('inscripciones.confirmacion_pdf', [
            'inscripcion' => $inscripcion,
            'evento' => $evento
        ]);

        return $pdf->download('confirmacion_' . $evento->id . '.pdf');
    }
}
