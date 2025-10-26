<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UsuariosModel;
use App\Models\CajasModel;
use App\Models\RolesModel;

class Usuarios extends BaseController
{
    protected $usuarios, $cajas, $roles;

    public function __construct()
    {
        $this->usuarios = new UsuariosModel();
        $this->cajas = new CajasModel();
        $this->roles = new RolesModel();
    } // final construct

    public function index($activo = 1): string
    {
        $usuarios = $this->usuarios->where('estado', $activo)->findAll();
        $data = [
            'titulo' => 'Listado de Usuarios',
            'datos' => $usuarios
        ];
        return view('header')
            . view('usuarios/index', $data)
            . view('footer');
    } //Fin index


    public function registrar(): string
    {
        $cajas = $this->cajas->where('estado', 1)->findAll();
        $roles = $this->roles->where('estado', 1)->findAll();
        $data = [
            'titulo' => 'Registrar Usuarios',
            'cajas' => $cajas,
            'roles' => $roles
        ];
        return view('header')
            . view('usuarios/registrar', $data)
            . view('footer');
    } //fin de registrar

    public function guardar()
    {
        $validacion = \Config\Services::validation();
        $reglas = [
            'caja' => 'required',
            'rol' => 'required',
            'usuario' => 'required|alpha_space|min_length[3]|max_length[30]|is_unique[usuarios.usuario]',
            'nombre' => 'required|alpha_space|min_length[3]|max_length[100]',
            'password' => [
                'rules' => 'required|regex_match[/^[a-zA-Z0-9@#$*]+$/]|min_length[8]|max_length[20]',
                'errors' => [
                    'required' => 'El campo Password es obligatorio',
                    'min_length' => 'El campo Password debe tener mínimo 8 caracteres',
                    'max_length' => 'El campo Password no debe exceder 20 caracteres',
                    'regex_match' => 'El campo Password solo puede contener letras, numeros y los caracteres especiales @#$*'
                ]
            ],
            'repassword' => [
                'rules' => 'required|matches[password]',
                'errors' => [
                    'required' => 'El campo Confirmacion es obligatorio',
                    'matches' => 'Los Password no coinciden'

                ]
            ],

            'estado' => 'required',
        ];
        if (!$this->validate($reglas)) {
            return redirect()->back()->withInput()->with('validation', $validacion);
        } else {
            $hash = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
            $this->usuarios->save([
                'id_caja' => $this->request->getPost('caja'),
                'id_rol' => $this->request->getPost('rol'),
                'usuario' => $this->request->getPost('usuario'),
                'password' => $hash,
                'nombre' => $this->request->getPost('nombre'),
                'estado' => $this->request->getPost('estado')
            ]);
        }


        return redirect()->to(base_url() . 'usuarios');
    } //final guardar

    public function editar($id): string
    {
        $usuario = $this->usuarios->where('id', $id)->first();
        $cajas = $this->cajas->where('estado', 1)->findAll();
        $roles = $this->roles->where('estado', 1)->findAll();
        $data = [
            'titulo' => 'Modificar Usuarios',
            'usuario' => $usuario,
            'cajas' => $cajas,
            'roles' => $roles
        ];
        return view('header')
            . view('usuarios/editar', $data)
            . view('footer');
    } //final editar

    public function modificar()
    {
        $id = $this->request->getPost('id');

        $usua = $this->request->getPost('usuario');
        $nombre = $this->request->getPost('nombre');

        $usuariomodel = new UsuariosModel();
        $usuario = $usuariomodel->find($id);

        $validacion = \Config\Services::validation();
        $reglas = [
            'caja' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'El campo Caja es obligatorio'
                ]

            ],
            'rol' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'El campo Rol es obligatorio'
                ]
            ],

            'usuario' => "required|min_length[3]|max_length[50]".($usua !== $usuario['nombre'] ? "|is_unique[usuarios.usuario]" : ""),        
            'nombre' => "required|min_length[3]|max_length[50]".($nombre !== $usuario['nombre'] ? "|is_unique[usuarios.nombre]" : ""),

            'estado' => 'required',
           
        ];
        if (!$this->validate($reglas)) {
            return redirect()->back()->withInput()->with('validation', $validacion);
        }

        $this->usuarios->update($id, [
            'id_caja' => $this->request->getPost('caja'),
            'id_rol' => $this->request->getPost('rol'),
            'usuario' => $this->request->getPost('usuario'),
            'nombre' => $this->request->getPost('nombre'),
            'estado' => $this->request->getPost('estado'),
        ]);
    
        return redirect()->to(base_url() . 'usuarios');
    } //final de modificar

    public function eliminar($id)
    {
        $this->usuarios->update($id, [
            'estado' => 0
        ]);
        return redirect()->to(base_url() . 'usuarios');
    } //final eliminar

    public function eliminados($activo = 0): string
    {
        $usuarios = $this->usuarios->where('estado', $activo)->findAll();
        $data = [
            'titulo' => 'Usuarios Eliminados',
            'datos' => $usuarios
        ];
        return view('header')
            . view('usuarios/eliminados', $data)
            . view('footer');
    } //Fin index

    public function activar($id)
    {
        $this->usuarios->update($id, [
            'estado' => 1
        ]);
        return redirect()->to(base_url() . 'usuarios');
    }

    public function login()
    {
        return view('login');
    }

    public function validar()
    {
        $validacion = \Config\Services::validation();
        $reglas = [
            'usuario' => 'required|alpha_space|min_length[3]|max_length[30]|',
            'password' => [
                'rules' => 'required|regex_match[/^[a-zA-Z0-9@#$*]+$/]|min_length[8]|max_length[20]',
                'errors' => [
                    'required' => 'El campo Password es obligatorio',
                    'min_length' => 'El campo Password debe tener mínimo 8 caracteres',
                    'max_length' => 'El campo Password no debe exceder 20 caracteres',
                    'regex_match' => 'El campo Password solo puede contener letras, numeros y los caracteres especiales @#$*'
                ]
            ]

        ];
        if (!$this->validate($reglas)) {
            return redirect()->back()->withInput()->with('validation',$validacion);
        } else {
            $usuario = $this->request->getPost('usuario');
            $password = $this->request->getPost('password');
            $datosusuario = $this->usuarios->where('usuario',$usuario)->first();
            if ($datosusuario != null) {
                if (password_verify($password, $datosusuario['password'])) {
                    $datossesion = [
                        'id_usuario' => $datosusuario['id'],
                        'usuario' => $datosusuario['usuario'],
                        'nombre' => $datosusuario['nombre'],
                        'id_caja' => $datosusuario['id_caja'],
                        'id_rol' => $datosusuario['id_rol']
                    ];
                    $session = session();
                    $session->set($datossesion);

                    return redirect()->to(base_url().'usuarios');
                } else {
                    $data['error'] = "El usuario no existe";
                    return view('login', $data);
                }
            } else {
                $data['error'] = "El Password no coincide";
                return view('login', $data);
            } // datosusuario null

        } //finalizar if/else de validate

    } 

    public function logout(){
        $session = session();
        $session->destroy();
        return redirect()->to(base_url());
    }

    public function errores(){
        return view('header')
        .view('errores')
        .view('footer');     
    }

    public function cambiarContrasena()
    {
        return view('header')
        .view('usuarios/cambiar_contrasena')
        .view('footer');    
    }

    public function actualizarContrasena()
{
    $idUsuario = session()->get('id_usuario'); // Obtener el id del usuario desde la sesión
    $usuario = $this->usuarios->find($idUsuario);

    $validacion = \Config\Services::validation();
    $reglas = [
        'password_actual' => [
            'rules' => 'required',
            'errors' => [
                'required' => 'El campo Contraseña actual es obligatorio.'
            ]
        ],
        'nueva_password' => [
            'rules' => 'required|regex_match[/^[a-zA-Z0-9@#$*]+$/]|min_length[8]|max_length[20]',
            'errors' => [
                'required' => 'El campo Nueva contraseña es obligatorio.',
                'min_length' => 'La Nueva contraseña debe tener mínimo 8 caracteres.',
                'max_length' => 'La Nueva contraseña no debe exceder 20 caracteres.',
                'regex_match' => 'La Nueva contraseña solo puede contener letras, números y los caracteres especiales @#$*.'
            ]
        ],
        'confirmar_password' => [
            'rules' => 'required|matches[nueva_password]',
            'errors' => [
                'required' => 'El campo Confirmar nueva contraseña es obligatorio.',
                'matches' => 'Las contraseñas no coinciden.'
            ]
        ]
    ];

    if (!$this->validate($reglas)) {
        return redirect()->back()->withInput()->with('validation', $validacion);
    }

    if (!password_verify($this->request->getPost('password_actual'), $usuario['password'])) {
        return redirect()->back()->with('error', 'La contraseña actual es incorrecta.');
    }

    $nuevaPasswordHash = password_hash($this->request->getPost('nueva_password'), PASSWORD_DEFAULT);
    $this->usuarios->update($idUsuario, ['password' => $nuevaPasswordHash]);

    return redirect()->to(base_url() . 'usuarios')->with('success', 'La contraseña se actualizó correctamente.');
}
    
} //Fin Controlador
