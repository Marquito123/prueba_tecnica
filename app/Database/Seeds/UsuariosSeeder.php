<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UsuariosSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nombre' => 'Juan',
                'apellidos' => 'Pérez García',
                'sexo' => 'Masculino',
                'email' => 'juan.perez@example.com',
                'telefono' => '5551234567',
                'codigo_postal' => '01000',
                'colonia' => 'San Ángel',
                'municipio' => 'Álvaro Obregón',
                'estado' => 'Ciudad de México',
                'tipo_usuario' => 'Administrativo',
                'password' => password_hash('Test@123', PASSWORD_DEFAULT),
                'estatus' => 'activo',
                'fecha_registro' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nombre' => 'María',
                'apellidos' => 'González López',
                'sexo' => 'Femenino',
                'email' => 'maria.gonzalez@example.com',
                'telefono' => '5559876543',
                'codigo_postal' => '06000',
                'colonia' => 'Centro',
                'municipio' => 'Cuauhtémoc',
                'estado' => 'Ciudad de México',
                'tipo_usuario' => 'Administrativo-Operativo',
                'password' => password_hash('Admin@456', PASSWORD_DEFAULT),
                'estatus' => 'activo',
                'fecha_registro' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nombre' => 'Carlos',
                'apellidos' => 'Rodríguez Martínez',
                'sexo' => 'Masculino',
                'email' => 'carlos.rodriguez@example.com',
                'telefono' => '5554567890',
                'codigo_postal' => '03100',
                'colonia' => 'Del Valle Centro',
                'municipio' => 'Benito Juárez',
                'estado' => 'Ciudad de México',
                'tipo_usuario' => 'Operativo',
                'password' => password_hash('Oper@789', PASSWORD_DEFAULT),
                'estatus' => 'activo',
                'fecha_registro' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nombre' => 'Ana',
                'apellidos' => 'Hernández Sánchez',
                'sexo' => 'Femenino',
                'email' => 'ana.hernandez@example.com',
                'telefono' => '5552345678',
                'codigo_postal' => '11000',
                'colonia' => 'Polanco',
                'municipio' => 'Miguel Hidalgo',
                'estado' => 'Ciudad de México',
                'tipo_usuario' => 'Administrativo',
                'password' => password_hash('Secure@321', PASSWORD_DEFAULT),
                'estatus' => 'activo',
                'fecha_registro' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nombre' => 'Luis',
                'apellidos' => 'Ramírez Torres',
                'sexo' => 'Masculino',
                'email' => 'luis.ramirez@example.com',
                'telefono' => '5558901234',
                'codigo_postal' => '04000',
                'colonia' => 'Coyoacán Centro',
                'municipio' => 'Coyoacán',
                'estado' => 'Ciudad de México',
                'tipo_usuario' => 'Operativo',
                'password' => password_hash('Pass@2024', PASSWORD_DEFAULT),
                'estatus' => 'inactivo',
                'fecha_registro' => date('Y-m-d H:i:s', strtotime('-5 days')),
                'created_at' => date('Y-m-d H:i:s', strtotime('-5 days')),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('usuarios')->insertBatch($data);
        
        echo "Se insertaron " . count($data) . " usuarios de prueba.\n";
    }
}
