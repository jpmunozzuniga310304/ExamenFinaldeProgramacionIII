<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\CajasModel;

class Cajas extends BaseController
{
    protected $cajas;

    public function __construct()
    {
        $this->cajas = new CajasModel();
    }// final construct
    
    public function index($activo = 1): string
    {
        $cajas = $this->cajas->where('estado',$activo)->findAll();
        $data = [
            'titulo' => 'Listado de Cajas',
            'datos' => $cajas 
        ];   
        return view('header')
        .view('cajas/index',$data)
        .view('footer');
    }//Fin index

    
    public function registrar(): string 
    {
        $data = [
            'titulo' => 'Registrar Cajas',
        ];   
        return view('header')
        .view('cajas/registrar',$data)
        .view('footer');
    }//fin de registrar

    public function guardar()
    {
        $validacion = \Config\Services::validation();
        $reglas=[

            'numero_caja' => [
                'rules' => 'required|numeric|is_unique[cajas.numero_caja]|max_length[1]',
                'errors' => [
                    'required'=>'El campo Numero Caja es obligatorio',
                    'numeric' => 'El campo Numero Caja solo permite numeros',
                    'is_unique' => 'El Numero Caja ingresado ya existe en la base de datos',
                    'max_length'=> 'El Numero Caja no puede tener mas de 1 digitos'

                ]
            ],

            'nombre' => 'required|alpha_space|min_length[3]|max_length[50]',
            'folio' => 'required',
            'estado' => 'required',
        ];
        if(!$this->validate($reglas)){
            return redirect()->back()->withInput()->with('validation', $validacion);
        }
        $this->cajas->save([
            'numero_caja'=> $this->request->getPost('numero_caja'),
            'nombre'=> $this->request->getPost('nombre'),
            'folio' => $this->request->getPost('folio'),
            'estado' => $this->request->getPost('estado')
        ]); 

        return redirect()->to(base_url().'cajas');
    }//final guardar

    public function editar($id): string
    {    
        $caja = $this->cajas->where('id',$id)->first();
        $data = [
            'titulo' => 'Modificar Cajas',
            'caja' => $caja
        ]; 
        return view('header')
        .view('cajas/editar',$data)
        .view('footer');

    }//final editar

    public function modificar()
    {
        $id = $this->request->getPost('id');
        $numero_caja = $this->request->getPost('numero_caja');
        $nombre = $this->request->getPost('nombre');

        $cajamodel = new CajasModel();
        $caja = $cajamodel->find($id);

        $validacion = \Config\Services::validation();
        $reglas = [

            'numero_caja' => [
                'rules' => "required|numeric|max_length[10]".($numero_caja !== $caja['numero_caja'] ? "|is_unique[cajas.numero_caja]" : ""),

                'errors' => [
                    'required'=>'El Campo Numero Caja es obligatorio',
                    'numeric' => 'El Campo Numero Caja solo permite numeros',
                    'is_unique' => 'El Numero Caja ingresado ya existe en la base de datos',
                    'max_length'=> 'El Numero Caja no puede tener más de 1 digito',

                ]
            ],
           
            'nombre' => "required|alpha_numeric_space|min_length[3]|max_length[50]".($nombre !== $caja['nombre'] ? "|is_unique[cajas.nombre]" : ""),
            'estado' => 'required',
        ];
        if (!$this->validate($reglas)) {
            return redirect()->back()->withInput()->with('validation', $validacion);
        }

        $id = $this->request->getPost('id');
        $this->cajas->update($id,[
            'nombre'=>$this->request->getPost('nombre'),
            'folio' => $this->request->getPost('folio'),
            'estado' => $this->request->getPost('estado'),
        ]);     
        return redirect()->to(base_url().'cajas');
    }//final de modificar

    public function eliminar($id)
    {
        $this->cajas->update($id,[
            'estado'=>0
        ]);
        return redirect()->to(base_url().'cajas');
    }//final eliminar

    public function eliminadas($activo = 0): string
    {
        $cajas = $this->cajas->where('estado',$activo)->findAll();
        $data = [
            'titulo' => 'Cajas Eliminadas',
            'datos' => $cajas
        ];   
        return view('header')
        .view('cajas/eliminadas',$data)
        .view('footer');
    }//Fin index

    public function activar($id)
    {
        $this->cajas->update($id,[
            'estado'=>1
        ]);
        return redirect()->to(base_url().'cajas');
    }
}//Fin Controlador