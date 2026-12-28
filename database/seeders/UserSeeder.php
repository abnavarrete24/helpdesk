<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Un usuario de prueba por rol. Todos con la contraseña "password".
     * Requiere que DepartmentSeeder se haya ejecutado antes.
     */
    public function run(): void
    {
        // Busca el id por nombre para no depender de que el id sea 1, 2, 3...
        $ti = Department::where('name', 'Tecnologías de la Información')->value('id');
        $redes = Department::where('name', 'Infraestructura y Redes')->value('id');

        $users = [
            ['name' => 'Administrador', 'email' => 'admin@helpdesk.test',    'role' => 'administrador', 'department_id' => $ti],
            ['name' => 'Agente Uno',    'email' => 'agente1@helpdesk.test',  'role' => 'agente',        'department_id' => $ti],
            ['name' => 'Agente Dos',    'email' => 'agente2@helpdesk.test',  'role' => 'agente',        'department_id' => $redes],
            ['name' => 'Cliente Uno',   'email' => 'cliente1@helpdesk.test', 'role' => 'cliente',       'department_id' => null],
            ['name' => 'Cliente Dos',   'email' => 'cliente2@helpdesk.test', 'role' => 'cliente',       'department_id' => null],
        ];

        foreach ($users as $user) {
            // El cast 'hashed' del modelo User cifra la contraseña automáticamente
            User::updateOrCreate(
                ['email' => $user['email']],
                $user + ['password' => 'password'],
            );
        }
    }
}
