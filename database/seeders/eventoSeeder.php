<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Evento;

class EventoSeeder extends Seeder
{
    public function run(): void
    {
        $eventos = [
            [
                'nombre'      => 'Copa Motocross Ibagué 2026',
                'descripcion' => 'Primera fecha del campeonato regional de motocross. Pista de tierra con saltos de alta dificultad en el corazón del Tolima.',
                'lugar'       => 'Ibagué, Tolima',
                'fecha'       => '2026-07-15',
                'categoria'   => 'Motocross',
                'estado'      => 'activo',
            ],
            [
                'nombre'      => 'Enduro Extremo Medellín',
                'descripcion' => 'Recorrido de 80km por las montañas antioqueñas. Apto para pilotos con experiencia en enduro.',
                'lugar'       => 'Medellín, Antioquia',
                'fecha'       => '2026-08-02',
                'categoria'   => 'Enduro',
                'estado'      => 'activo',
            ],
            [
                'nombre'      => 'Supercross Arena Ibagué',
                'descripcion' => 'Evento en el coliseo de Ibagué. Obstáculos artificiales y saltos de alta velocidad.',
                'lugar'       => 'Ibagué, Tolima',
                'fecha'       => '2026-08-20',
                'categoria'   => 'Supercross',
                'estado'      => 'activo',
            ],
            [
                'nombre'      => 'Rally Montañas de Antioquia',
                'descripcion' => 'Clásico rally por las carreteras y caminos de Antioquia. 200km de terreno mixto.',
                'lugar'       => 'Medellín, Antioquia',
                'fecha'       => '2026-09-10',
                'categoria'   => 'Rally',
                'estado'      => 'activo',
            ],
            [
                'nombre'      => 'MX Racing Colombia — Gran Final',
                'descripcion' => 'Gran final del campeonato colombiano. Todas las categorías presentes en Ibagué.',
                'lugar'       => 'Ibagué, Tolima',
                'fecha'       => '2026-10-05',
                'categoria'   => 'Motocross',
                'estado'      => 'activo',
            ],
        ];

        foreach ($eventos as $evento) {
            Evento::create($evento);
        }
    }
}