<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Áreas de soporte a las que pertenecen los agentes.
     */
    public function run(): void
    {
        $departments = [
            'Tecnologías de la Información',
            'Infraestructura y Redes',
            'Facturación',
            'Recursos Humanos',
        ];

        foreach ($departments as $name) {
            // firstOrCreate: si ya existe no lo duplica al volver a ejecutar el seeder
            Department::firstOrCreate(['name' => $name]);
        }
    }
}
