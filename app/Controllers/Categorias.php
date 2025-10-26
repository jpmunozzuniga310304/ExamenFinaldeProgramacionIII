<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\CategoriasModel;

class Categorias extends BaseController
{
    protected $categorias;

    public function __construct()
    {
        $this->categorias = new CategoriasModel();
    }// final construct
    
    public function index($activo = 1): string
    {
        $categorias = $this->categorias->where('estado',$activo)->findAll();
        $data = [
            'titulo' => 'Listado de Categorias',
            'datos' => $categorias
        ];   
        return view('header')
        .view('categorias/index',$data)
        .view('footer');
    }//Fin index

    public function registrar(): string 
    {
        $data = [
            'titulo' => 'Registrar Categorias',
        ];   
        return view('header')
        .view('categorias/registrar',$data)
        .view('footer');
    }//fin de registrar

    public function guardar()
    {
        $validacion = \Config\Services::validation();
        $reglas=[
            'nombre' => 'required|alpha_space|min_length[3]|max_length[50]',
        ];
        if(!$this->validate($reglas)){
            return redirect()->back()->withInput()->with('validation', $validacion);
        }
        $this->categorias->save([
            'nombre'=> $this->request->getPost('nombre'),
        ]); 

        return redirect()->to(base_url().'categorias');
    }//final guardar

    public function editar($id): string
    {
        
        $categoria = $this->categorias->where('id', $id)->first();
        $data = [
            'titulo' => 'Modificar Categorias',
            'datos' => $categoria
        ]; 
        return view('header')
        .view('categorias/editar',$data)
        .view('footer');

    }//final editar

    public function modificar()
    {
        $id = $this->request->getPost('id');
        $this->categorias->update($id,[
            'nombre'=>$this->request->getPost('nombre'),
            'fecha_crea'=>$this->request->getPost('fecha_crea'),
            'fecha_modifica'=>$this->request->getPost('fecha_modifica'),
        ]);     
        return redirect()->to(base_url().'categorias');
    }//final de modificar

    public function eliminar($id)
    {
        $this->categorias->update($id,[
            'estado'=>0
        ]);
        return redirect()->to(base_url().'categorias');
    }//final eliminar

    public function eliminadas($activo = 0): string
    {
        $categorias = $this->categorias->where('estado',$activo)->findAll();
        $data = [
            'titulo' => 'Categoria Eliminadas',
            'datos' => $categorias
        ];   
        return view('header')
        .view('categorias/eliminadas',$data)
        .view('footer');
    }//Fin index

    public function activar($id)
    {
        $this->categorias->update($id,[
            'estado'=>1
        ]);
        return redirect()->to(base_url().'categorias');
    }


}//Fin Controlador