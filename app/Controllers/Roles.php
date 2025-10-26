<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\RolesModel;

class Roles extends BaseController
{
    protected $roles;

    public function __construct()
    {
        $this->roles = new RolesModel();
    }// final construct
    
    public function index($activo = 1): string
    {
        $roles = $this->roles->where('estado',$activo)->findAll();
        $data = [
            'titulo' => 'Listado de Roles',
            'datos' => $roles
        ];   
        return view('header')
        .view('roles/index',$data)
        .view('footer');
    }//Fin index

    
    public function registrar(): string 
    {
        $data = [
            'titulo' => 'Registrar Roles',
        ];   
        return view('header')
        .view('roles/registrar',$data)
        .view('footer');
    }//fin de registrar

    public function guardar()
    {
        $validacion = \Config\Services::validation();
        $reglas=[
            'nombre' => 'required|alpha_space|min_length[3]|max_length[50]',
            'estado' => 'required',
        ];
        if(!$this->validate($reglas)){
            return redirect()->back()->withInput()->with('validation', $validacion);
        }
        $this->roles->save([
            'nombre'=> $this->request->getPost('nombre'),
            'estado'=> $this->request->getPost('estado')
        ]); 

        return redirect()->to(base_url().'roles');
    }//final guardar

    public function editar($id): string
    {    
        $rol = $this->roles->where('id',$id)->first();
        $data = [
            'titulo' => 'Modificar Roles',
            'rol' => $rol
        ]; 
        return view('header')
        .view('roles/editar',$data)
        .view('footer');

    }//final editar

    public function modificar()
    {
        $id = $this->request->getPost('id');
        $nombre = $this->request->getPost('nombre');

        $rolmodel = new RolesModel();
        $rol = $rolmodel->find($id);

        $validacion = \Config\Services::validation();
        $reglas = [
           
            'nombre' => "required|alpha_numeric_space|min_length[3]|max_length[50]".($nombre !== $rol['nombre'] ? "|is_unique[roles.nombre]" : ""),
            'estado' => 'required',
        ];
        if (!$this->validate($reglas)) {
            return redirect()->back()->withInput()->with('validation', $validacion);
        }
        
        $id = $this->request->getPost('id');
        $this->roles->update($id,[
            'nombre'=>$this->request->getPost('nombre'),
            'estado'=>$this->request->getPost('estado'),
        ]);     
        return redirect()->to(base_url().'roles');
    }//final de modificar

    public function eliminar($id)
    {
        $this->roles->update($id,[
            'estado'=>0
        ]);
        return redirect()->to(base_url().'roles');
    }//final eliminar

    public function eliminados($activo = 0): string
    {
        $roles = $this->roles->where('estado',$activo)->findAll();
        $data = [
            'titulo' => 'Roles Eliminados',
            'datos' => $roles 
        ];   
        return view('header')
        .view('roles/eliminados',$data)
        .view('footer');
    }//Fin index

    public function activar($id)
    {
        $this->roles->update($id,[
            'estado'=>1
        ]);
        return redirect()->to(base_url().'roles');
    }
}//Fin Controlador