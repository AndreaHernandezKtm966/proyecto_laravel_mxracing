<?php

namespace App\Mail;

use App\Models\Evento;
use App\Models\Inscripcion;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReservaConfirmadaMail extends Mailable
{
    use Queueable, SerializesModels;

    public $inscripcion;
    public $evento;

    public function __construct(Inscripcion $inscripcion, Evento $evento)
    {
        $this->inscripcion = $inscripcion;
        $this->evento = $evento;
    }

    public function build()
    {
        return $this->subject('Tu reserva en MX Racing fue creada con éxito')
            ->view('emails.reserva_confirmada');
    }
}
