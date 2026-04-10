<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table            = 'usuarios';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nombre', 
        'apellidos', 
        'sexo', 
        'email', 
        'telefono',
        'codigo_postal', 
        'colonia', 
        'municipio', 
        'estado',
        'tipo_usuario', 
        'password', 
        'estatus', 
        'fecha_registro'
    ];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules = [
        'nombre' => [
            'rules' => 'required|min_length[2]|max_length[100]',
            'errors' => [
                'required' => 'El nombre es obligatorio',
                'min_length' => 'El nombre debe tener al menos 2 caracteres',
                'max_length' => 'El nombre no puede exceder 100 caracteres'
            ]
        ],
        'apellidos' => [
            'rules' => 'required|min_length[2]|max_length[100]',
            'errors' => [
                'required' => 'Los apellidos son obligatorios',
                'min_length' => 'Los apellidos deben tener al menos 2 caracteres',
                'max_length' => 'Los apellidos no pueden exceder 100 caracteres'
            ]
        ],
        'sexo' => [
            'rules' => 'required|in_list[Masculino,Femenino,Otro]',
            'errors' => [
                'required' => 'El sexo es obligatorio',
                'in_list' => 'Debe seleccionar una opción válida'
            ]
        ],
        'email' => [
            'rules' => 'required|valid_email|is_unique[usuarios.email,id,{id}]|max_length[150]',
            'errors' => [
                'required' => 'El correo electrónico es obligatorio',
                'valid_email' => 'Debe ingresar un correo electrónico válido',
                'is_unique' => 'Este correo electrónico ya está registrado',
                'max_length' => 'El correo no puede exceder 150 caracteres'
            ]
        ],
        'telefono' => [
            'rules' => 'required|numeric|min_length[10]|max_length[20]',
            'errors' => [
                'required' => 'El teléfono es obligatorio',
                'numeric' => 'El teléfono debe contener solo números',
                'min_length' => 'El teléfono debe tener al menos 10 dígitos',
                'max_length' => 'El teléfono no puede exceder 20 dígitos'
            ]
        ],
        'codigo_postal' => [
            'rules' => 'required|numeric|exact_length[5]',
            'errors' => [
                'required' => 'El código postal es obligatorio',
                'numeric' => 'El código postal debe contener solo números',
                'exact_length' => 'El código postal debe tener 5 dígitos'
            ]
        ],
        'colonia' => [
            'rules' => 'required|max_length[150]',
            'errors' => [
                'required' => 'La colonia es obligatoria',
                'max_length' => 'La colonia no puede exceder 150 caracteres'
            ]
        ],
        'municipio' => [
            'rules' => 'required|max_length[150]',
            'errors' => [
                'required' => 'El municipio/delegación es obligatorio',
                'max_length' => 'El municipio no puede exceder 150 caracteres'
            ]
        ],
        'estado' => [
            'rules' => 'required|max_length[100]',
            'errors' => [
                'required' => 'El estado es obligatorio',
                'max_length' => 'El estado no puede exceder 100 caracteres'
            ]
        ],
        'tipo_usuario' => [
            'rules' => 'required|in_list[Administrativo,Administrativo-Operativo,Operativo]',
            'errors' => [
                'required' => 'El tipo de usuario es obligatorio',
                'in_list' => 'Debe seleccionar un tipo de usuario válido'
            ]
        ]
    ];
    
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['hashPassword'];
    protected $afterInsert    = [];
    protected $beforeUpdate   = ['hashPassword'];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
    
    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }
    
    public function generarPassword()
    {
        $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lowercase = 'abcdefghijklmnopqrstuvwxyz';
        $numbers = '0123456789';
        $special = '!@#$%&*';
        
        $password = '';
        $password .= $uppercase[random_int(0, strlen($uppercase) - 1)];
        $password .= $special[random_int(0, strlen($special) - 1)];
        
        $allChars = $uppercase . $lowercase . $numbers . $special;
        for ($i = 0; $i < 6; $i++) {
            $password .= $allChars[random_int(0, strlen($allChars) - 1)];
        }
        
        return str_shuffle($password);
    }
}
