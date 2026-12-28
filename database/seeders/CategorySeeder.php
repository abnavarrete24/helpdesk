<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Categorías para clasificar los tickets.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Hardware',          'description' => 'Fallas de equipos: computadoras, impresoras, monitores y periféricos.'],
            ['name' => 'Software',          'description' => 'Errores, instalación o actualización de programas y sistemas.'],
            ['name' => 'Red e Internet',    'description' => 'Problemas de conexión, Wi-Fi, VPN o lentitud de la red.'],
            ['name' => 'Accesos y cuentas', 'description' => 'Alta de usuarios, contraseñas olvidadas y permisos.'],
            ['name' => 'Otros',             'description' => 'Solicitudes que no encajan en las demás categorías.'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['name' => $category['name']], $category);
        }
    }
}
