<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    /**
     * Estados del ciclo de vida del ticket, con el color de su etiqueta.
     */
    public function run(): void
    {
        $statuses = [
            ['name' => 'Abierto',    'color' => '#0d6efd'], // azul
            ['name' => 'En proceso', 'color' => '#ffc107'], // amarillo
            ['name' => 'Cerrado',    'color' => '#198754'], // verde
            ['name' => 'Cancelado',  'color' => '#dc3545'], // rojo
        ];

        foreach ($statuses as $status) {
            Status::updateOrCreate(['name' => $status['name']], $status);
        }
    }
}
