<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\UnidadesModel;

class Unidades extends BaseController
{
    protected $unidades;

    public function __construct()
    {
        $this->unidades = new UnidadesModel();
    }// final construct
    
    public function index($activo = 1): string
    {
        $unidades = $this->unidades->where('estado',$activo)->findAll();
        $data = [
            'titulo' => 'Listado de Unidades',
            'datos' => $unidades 
        ];   
        return view('header')
        .view('unidades/index',$data)
        .view('footer');
    }//Fin index

    
    public function registrar(): string 
    {
        $data = [
            'titulo' => 'Registrar Unidades',
        ];   
        return view('header')
        .view('unidades/registrar',$data)
        .view('footer');
    }//fin de registrar

    public function guardar()
    {
        $validacion = \Config\Services::validation();
        $reglas=[
            'nombre' => 'required|alpha_space|min_length[3]|max_length[50]',
            'siglas' => 'required|alpha|min_length[1]|max_length[10]|is_unique[unidades.siglas]',
        ];
        if(!$this->validate($reglas)){
            return redirect()->back()->withInput()->with('validation', $validacion);
        }
        $this->unidades->save([
            'nombre'=> $this->request->getPost('nombre'),
            'siglas'=> $this->request->getPost('siglas'),
        ]); 

        return redirect()->to(base_url().'unidades');
    }//final guardar

    public function editar($id): string
    {    
        $unidad = $this->unidades->where('id',$id)->first();
        $data = [
            'titulo' => 'Modificar Unidades',
            'datos' => $unidad
        ]; 
        return view('header')
        .view('unidades/editar',$data)
        .view('footer');

    }//final editar

    public function modificar()
    {
        $id = $this->request->getPost('id');
        $this->unidades->update($id,[
            'nombre'=>$this->request->getPost('nombre'),
            'siglas'=>$this->request->getPost('siglas'),
        ]);     
        return redirect()->to(base_url().'unidades');
    }//final de modificar

    public function eliminar($id)
    {
        $this->unidades->update($id,[
            'estado'=>0
        ]);
        return redirect()->to(base_url().'unidades');
    }//final eliminar

    public function eliminados($activo = 0): string
    {
        $unidades = $this->unidades->where('estado',$activo)->findAll();
        $data = [
            'titulo' => 'Unidades Eliminados',
            'datos' => $unidades 
        ];   
        return view('header')
        .view('unidades/eliminados',$data)
        .view('footer');
    }//Fin index

    public function activar($id)
    {
        $this->unidades->update($id,[
            'estado'=>1
        ]);
        return redirect()->to(base_url().'unidades');
    }
}//Fin Controlador