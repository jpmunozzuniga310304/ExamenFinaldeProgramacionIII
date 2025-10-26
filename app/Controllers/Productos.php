<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductosModel;
use App\Models\CategoriasModel;
use App\Models\UnidadesModel;


class Productos extends BaseController
{
    protected $productos;
    protected $unidades;
    protected $categorias;

    public function __construct()
    {
        $this->productos = new ProductosModel();
        $this->unidades = new UnidadesModel();
        $this->categorias = new CategoriasModel();
    } // final construct

    public function index($activo = 1): string
    {
        $productos = $this->productos->where('estado', $activo)->findAll();
        $data = [
            'titulo' => 'Listado de Productos',
            'datos' => $productos
        ];
        return view('header')
            . view('productos/index', $data)
            . view('footer');
    } //Fin index

    public function registrar(): string
    {
        $unidades = $this->unidades->where('estado', 1)->findAll();
        $categorias = $this->categorias->where('estado', 1)->findAll();
        $data = [
            'titulo' => 'Registrar Productos',
            'unidades' => $unidades,
            'categorias' => $categorias,
        ];
        return view('header')
            . view('productos/registrar', $data)
            . view('footer');
    } //fin de registrar

    public function guardar()
    {
        $validacion = \Config\Services::validation();
        $reglas = [
            'unidad' => [
                'rules' => 'required',
                'errors' => [
                    'required'=>'El campo Unidad es obligatorio'
                ]

            ],
            'categoria' => [
                'rules' => 'required',
                'errors' => [
                    'required'=>'El campo Categoria es obligatorio'
                ]
            ],

            'codigo' => [
                'rules' => 'required|numeric|is_unique[productos.codigo]|max_length[10]',
                'errors' => [
                    'required'=>'El campo Codigo es obligatorio',
                    'numeric' => 'El campo Codigo solo permite numeros',
                    'is_unique' => 'El Codigo ingresado ya existe en la base de datos',
                    'max_length'=> 'El Codigo no puede tener mas de 10 digitos'

                ]
            ],
           
            'nombre' => 'required|alpha_numeric_space|min_length[3]|max_length[50]|is_unique[productos.nombre]',
            'precioventa' => 'required|decimal',
            'preciocompra' => 'required|decimal',
            'activo' => 'required',
            'estado' => 'required',
        ];
        if (!$this->validate($reglas)) {
            return redirect()->back()->withInput()->with('validation', $validacion);
        }
        $this->productos->save([
            'id_unidad' => $this->request->getPost('unidad'),
            'id_categoria' => $this->request->getPost('categoria'),
            'codigo' => $this->request->getPost('codigo'),
            'nombre' => $this->request->getPost('nombre'),
            'precioventa' => $this->request->getPost('precioventa'),
            'preciocompra' => $this->request->getPost('preciocompra'),
            'existencias' => $this->request->getPost('existencias'),
            'stock_minimo' => $this->request->getPost('stock_minimo'),
            'activo' => $this->request->getPost('activo'),
            'estado' => $this->request->getPost('estado')
        ]);

        return redirect()->to(base_url() . 'productos');
    } //final guardar

    public function editar($id): string
    {
        $producto = $this->productos->where('id',$id)->first();
        $unidades = $this->unidades->where('estado', 1)->findAll();
        $categorias = $this->categorias->where('estado', 1)->findAll();
        $data = [
            'titulo' => 'Modificar Productos',
            'producto' => $producto,
            'unidades' => $unidades,
            'categorias' => $categorias
        ];
        return view('header')
            . view('productos/editar', $data)
            . view('footer');
    } //final editar

    public function modificar()
    {
        $id = $this->request->getPost('id');
        $codigo = $this->request->getPost('codigo');
        $nombre = $this->request->getPost('nombre');

        $productomodel = new ProductosModel();
        $producto = $productomodel->find($id);

        $validacion = \Config\Services::validation();
        $reglas = [
            'unidad' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'El campo Unidad es obligatorio'
                ]

            ],
            'categoria' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'El campo Categoria es obligatorio'
                ]
            ],

            'codigo' => [
                'rules' => "required|numeric|max_length[10]".($codigo !== $producto['codigo'] ? "|is_unique[productos.codigo]" : ""),

                'errors' => [
                    'required'=>'El campo Categoria es obligatorio',
                    'numeric' => 'El campo Categoria solo permite numeros',
                    'is_unique' => 'El Codigo ingresado ya existe en la base de datos',
                    'max_length'=> 'El Codigo no puede tener más de 10 digitos',

                ]
            ],
           
            'nombre' => "required|alpha_numeric_space|min_length[3]|max_length[50]".($nombre !== $producto['nombre'] ? "|is_unique[productos.nombre]" : ""),
            'precioventa' => 'required|decimal',
            'preciocompra' => 'required|decimal',
            'activo' => 'required',
            'estado' => 'required',
        ];
        if (!$this->validate($reglas)) {
            return redirect()->back()->withInput()->with('validation', $validacion);
        }

        $this->productos->update($id, [
            'id_unidad' => $this->request->getPost('unidad'),
            'id_categoria' => $this->request->getPost('categoria'),
            'codigo' => $this->request->getPost('codigo'),
            'nombre' => $this->request->getPost('nombre'),
            'precioventa' => $this->request->getPost('precioventa'),
            'preciocompra' => $this->request->getPost('preciocompra'),
            'existencias' => $this->request->getPost('existencias'),
            'stock_minimo' => $this->request->getPost('stock_minimo'),
            'activo' => $this->request->getPost('activo'),
            'estado' => $this->request->getPost('estado'),
        ]);
        
        return redirect()->to(base_url() . 'productos');
    } //final de modificar

    public function eliminar($id)
    {
        $this->productos->update($id, [
            'estado' => 0
        ]);
        return redirect()->to(base_url() . 'productos');
    } //final eliminar

    public function eliminadas($activo = 0): string
    {
        $productos = $this->productos->where('estado', $activo)->findAll();
        $data = [
            'titulo' => 'Productos Eliminadas',
            'datos' => $productos
        ];
        return view('header')
            . view('productos/eliminadas', $data)
            . view('footer');
    } //Fin index

    public function activar($id)
    {
        $this->productos->update($id, [
            'estado' => 1
        ]);
        return redirect()->to(base_url() . 'productos');
    }
}//Fin Controlador