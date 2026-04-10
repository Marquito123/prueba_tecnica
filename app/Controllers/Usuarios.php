<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UsuarioModel;
use CodeIgniter\HTTP\ResponseInterface;

class Usuarios extends BaseController
{
    protected $usuarioModel;
    
    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
        helper(['form', 'url']);
    }
    
    public function index()
    {
        $perPage = 10;
        $data['usuarios'] = $this->usuarioModel->paginate($perPage);
        $data['pager'] = $this->usuarioModel->pager;
        return $this->renderView('usuarios/index', $data);
    }
    
    public function crear()
    {
        return $this->renderView('usuarios/crear');
    }
    
    public function guardar()
    {
        $validation = \Config\Services::validation();
        
        if (!$this->validate($this->usuarioModel->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $password = $this->usuarioModel->generarPassword();
        
        $data = [
            'nombre' => $this->request->getPost('nombre'),
            'apellidos' => $this->request->getPost('apellidos'),
            'sexo' => $this->request->getPost('sexo'),
            'email' => $this->request->getPost('email'),
            'telefono' => $this->request->getPost('telefono'),
            'codigo_postal' => $this->request->getPost('codigo_postal'),
            'colonia' => $this->request->getPost('colonia'),
            'municipio' => $this->request->getPost('municipio'),
            'estado' => $this->request->getPost('estado'),
            'tipo_usuario' => $this->request->getPost('tipo_usuario'),
            'password' => $password,
            'estatus' => 'activo',
            'fecha_registro' => date('Y-m-d H:i:s')
        ];
        
        if ($this->usuarioModel->insert($data)) {
            return redirect()->to('usuarios')->with('password_generated', $password)->with('success', 'Usuario creado exitosamente');
        } else {
            return redirect()->back()->withInput()->with('error', 'Error al crear el usuario');
        }
    }
    
    public function ver($id)
    {
        $data['usuario'] = $this->usuarioModel->find($id);
        
        if (!$data['usuario']) {
            return redirect()->to('usuarios')->with('error', 'Usuario no encontrado');
        }
        
        return $this->renderView('usuarios/ver', $data);
    }
    
    public function editar($id)
    {
        $data['usuario'] = $this->usuarioModel->find($id);
        
        if (!$data['usuario']) {
            return redirect()->to('usuarios')->with('error', 'Usuario no encontrado');
        }
        
        return $this->renderView('usuarios/editar', $data);
    }
    
    public function actualizar($id)
    {
        $usuario = $this->usuarioModel->find($id);
        
        if (!$usuario) {
            return redirect()->to('usuarios')->with('error', 'Usuario no encontrado');
        }
        
        $rules = $this->usuarioModel->getValidationRules();
        $rules['email']['rules'] = 'required|valid_email|is_unique[usuarios.email,id,' . $id . ']|max_length[150]';
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $data = [
            'nombre' => $this->request->getPost('nombre'),
            'apellidos' => $this->request->getPost('apellidos'),
            'sexo' => $this->request->getPost('sexo'),
            'email' => $this->request->getPost('email'),
            'telefono' => $this->request->getPost('telefono'),
            'codigo_postal' => $this->request->getPost('codigo_postal'),
            'colonia' => $this->request->getPost('colonia'),
            'municipio' => $this->request->getPost('municipio'),
            'estado' => $this->request->getPost('estado'),
            'tipo_usuario' => $this->request->getPost('tipo_usuario')
        ];
        
        if ($this->usuarioModel->update($id, $data)) {
            return redirect()->to('usuarios')->with('success', 'Usuario actualizado exitosamente');
        } else {
            return redirect()->back()->withInput()->with('error', 'Error al actualizar el usuario');
        }
    }
    
    public function eliminar($id)
    {
        $usuario = $this->usuarioModel->find($id);
        
        if (!$usuario) {
            return redirect()->to('usuarios')->with('error', 'Usuario no encontrado');
        }
        
        if ($this->usuarioModel->update($id, ['estatus' => 'inactivo'])) {
            return redirect()->to('usuarios')->with('success', 'Usuario desactivado exitosamente');
        } else {
            return redirect()->to('usuarios')->with('error', 'Error al desactivar el usuario');
        }
    }
    
    public function obtenerDireccion()
    {
        $codigoPostal = $this->request->getGet('cp');
        
        if (!$codigoPostal) {
            return $this->response->setJSON(['error' => 'Código postal requerido']);
        }
        
        $client = \Config\Services::curlrequest();
        $token = 'b67a7d45-dbd9-46a1-8d5a-296d718ffccc';
        
        try {
            $response = $client->get('https://api.copomex.com/query/info_cp/' . $codigoPostal . '?token=' . $token);
            $data = json_decode($response->getBody(), true);
            
            return $this->response->setJSON($data);
        } catch (\Exception $e) {
            return $this->response->setJSON(['error' => 'Error al consultar la API']);
        }
    }
    
    public function exportarExcel()
    {
        $usuarios = $this->usuarioModel->findAll();
        
        $filename = 'reporte_usuarios_' . date('Y-m-d_H-i-s') . '.csv';
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        fputcsv($output, ['ID', 'Nombre', 'Apellidos', 'Email', 'Teléfono', 'Tipo Usuario', 'Estatus', 'Fecha Registro']);
        
        foreach ($usuarios as $usuario) {
            fputcsv($output, [
                $usuario['id'],
                $usuario['nombre'],
                $usuario['apellidos'],
                $usuario['email'],
                $usuario['telefono'],
                $usuario['tipo_usuario'],
                $usuario['estatus'],
                $usuario['fecha_registro']
            ]);
        }
        
        fclose($output);
        exit;
    }
}
