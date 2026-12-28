<?php

namespace Database\Seeders;

use App\Models\Priority;
use Illuminate\Database\Seeder;

class PrioritySeeder extends Seeder
{
    /**
     * Prioridades con su tiempo máximo de respuesta en horas.
     */
    public function run(): void
    {
        $priorities = [
            ['name' => 'Baja',  'response_time' => 72],
            ['name' => 'Media', 'response_time' => 48],
            ['name' => 'Alta',  'response_time' => 24],
        ];

        foreach ($priorities as $priority) {
            Priority::updateOrCreate(['name' => $priority['name']], $priority);
        }
    }
}
