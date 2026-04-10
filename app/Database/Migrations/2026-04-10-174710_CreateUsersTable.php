<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nombre' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'apellidos' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'sexo' => [
                'type'       => 'ENUM',
                'constraint' => ['Masculino', 'Femenino', 'Otro'],
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'unique'     => true,
            ],
            'telefono' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'codigo_postal' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
            ],
            'colonia' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'municipio' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'estado' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'tipo_usuario' => [
                'type'       => 'ENUM',
                'constraint' => ['Administrativo', 'Administrativo-Operativo', 'Operativo'],
            ],
            'password' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'estatus' => [
                'type'       => 'ENUM',
                'constraint' => ['activo', 'inactivo'],
                'default'    => 'activo',
            ],
            'fecha_registro' => [
                'type' => 'DATETIME',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->createTable('usuarios');
    }

    public function down()
    {
        $this->forge->dropTable('usuarios');
    }
}
