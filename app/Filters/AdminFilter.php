<?php 

namespace APP\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AdminFilter implements FilterInterface{

    public function before(RequestInterface $request, $arguments = null){
        $session = session();
        if($session->get('id_rol') != '1'){
            return redirect()->to('/usuarios/errores')->with('error', 'Acceso Denegado. Solo para Administradores');
        }
        
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null){
        //No se necesita nada aca
        
    }


}//final class