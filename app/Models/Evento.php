<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
        'lugar',
        'fecha',
        'categoria',
        'estado',
    ];

    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class);
    }
}
