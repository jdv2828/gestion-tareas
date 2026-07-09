<?php

namespace Database\Seeders;

use App\Models\Tarea;
use Illuminate\Database\Seeder;

class TareaSeeder extends Seeder
{
    public function run(): void
    {
        $tarea1 = Tarea::create([
            'titulo'            => 'Implementar autenticación JWT',
            'descripcion'       => 'Crear middleware de autenticación usando JWT para proteger las rutas de la API',
            'estado'            => 'en_progreso',
            'fecha_vencimiento' => '2026-07-20',
            'prioridad_id'      => 3, // ALTA
        ]);
        $tarea1->etiquetas()->sync([1]); // DEV

        $tarea2 = Tarea::create([
            'titulo'            => 'Escribir tests de integración',
            'descripcion'       => 'Cubrir los endpoints críticos con tests de integración usando PHPUnit',
            'estado'            => 'pendiente',
            'fecha_vencimiento' => '2026-07-25',
            'prioridad_id'      => 2, // MEDIA
        ]);
        $tarea2->etiquetas()->sync([2]); // QA

        $tarea3 = Tarea::create([
            'titulo'            => 'Revisión de perfiles',
            'descripcion'       => 'Revisar perfiles del equipo y actualizar skills',
            'estado'            => 'completada',
            'fecha_vencimiento' => '2026-07-10',
            'prioridad_id'      => 1, // BAJA
        ]);
        $tarea3->etiquetas()->sync([3]); // RRHH
    }
}
