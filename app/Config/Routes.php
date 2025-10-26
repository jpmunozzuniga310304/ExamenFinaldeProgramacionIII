<?php
//use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Usuarios::login');
$routes->get('/unidades', 'Unidades::index');
$routes->get('/unidades/registrar', 'Unidades::registrar');
$routes->post('/unidades/guardar', 'Unidades::guardar');
$routes->get('/unidades/editar/(:num)', 'Unidades::editar/$1');
$routes->post('/unidades/modificar', 'Unidades::modificar');
$routes->get('/unidades/eliminar/(:num)', 'Unidades::eliminar/$1');
$routes->get('/unidades/eliminados', 'Unidades::eliminados');
$routes->get('/unidades/activar/(:num)', 'Unidades::activar/$1');

$routes->get('/categorias', 'Categorias::index');
$routes->get('/categorias/registrar', 'Categorias::registrar');
$routes->post('/categorias/guardar', 'Categorias::guardar');
$routes->get('/categorias/editar/(:num)', 'Categorias::editar/$1');
$routes->post('/categorias/modificar', 'Categorias::modificar');
$routes->get('/categorias/eliminar/(:num)', 'Categorias::eliminar/$1');
$routes->get('/categorias/eliminadas', 'Categorias::eliminadas');
$routes->get('/categorias/activar/(:num)', 'Categorias::activar/$1');

$routes->get('/productos', 'Productos::index');
$routes->get('/productos/registrar', 'Productos::registrar');
$routes->post('/productos/guardar', 'Productos::guardar');
$routes->get('/productos/editar/(:num)', 'Productos::editar/$1');
$routes->post('/productos/modificar', 'Productos::modificar');
$routes->get('/productos/eliminar/(:num)', 'Productos::eliminar/$1');
$routes->get('/productos/eliminadas', 'Productos::eliminadas');
$routes->get('/productos/activar/(:num)', 'Productos::activar/$1');

$routes->get('/usuarios', 'Usuarios::index');
$routes->get('/usuarios/registrar', 'Usuarios::registrar', ['filter'=>'admin']);
$routes->post('/usuarios/guardar', 'Usuarios::guardar');
$routes->get('/usuarios/editar/(:num)', 'Usuarios::editar/$1');
$routes->post('/usuarios/modificar', 'Usuarios::modificar');
$routes->get('/usuarios/eliminar/(:num)', 'Usuarios::eliminar/$1');
$routes->get('/usuarios/eliminados', 'Usuarios::eliminados');
$routes->get('/usuarios/activar/(:num)', 'Usuarios::activar/$1');
$routes->post('/usuarios/validar', 'Usuarios::validar');
$routes->get('/usuarios/logout', 'Usuarios::logout');
$routes->get('/usuarios/errores', 'Usuarios::errores');
$routes->get('/usuarios/cambiarContrasena', 'Usuarios::cambiarContrasena');
$routes->post('/usuarios/actualizarContrasena', 'Usuarios::actualizarContrasena');

$routes->get('/roles', 'Roles::index');
$routes->get('/roles/registrar', 'Roles::registrar');
$routes->post('/roles/guardar', 'Roles::guardar');
$routes->get('/roles/editar/(:num)', 'Roles::editar/$1');
$routes->post('/roles/modificar', 'Roles::modificar');
$routes->get('/roles/eliminar/(:num)', 'Roles::eliminar/$1');
$routes->get('/roles/eliminados', 'Roles::eliminados');
$routes->get('/roles/activar/(:num)', 'Roles::activar/$1');

$routes->get('/cajas', 'Cajas::index');
$routes->get('/cajas/registrar', 'Cajas::registrar');
$routes->post('/cajas/guardar', 'Cajas::guardar');
$routes->get('/cajas/editar/(:num)', 'Cajas::editar/$1');
$routes->post('/cajas/modificar', 'Cajas::modificar');
$routes->get('/cajas/eliminar/(:num)', 'Cajas::eliminar/$1');
$routes->get('/cajas/eliminadas', 'Cajas::eliminadas');
$routes->get('/cajas/activar/(:num)', 'Cajas::activar/$1');










