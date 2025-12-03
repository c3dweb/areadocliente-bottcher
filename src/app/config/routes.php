<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	http://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There area two reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router what URI segments to use if those provided
| in the URL cannot be matched to a valid route.
|
*/

$route['default_controller'] = "home";
$route['404_override'] = 'erro/e404';

//Login
$route['login'] = 'LoginController';
$route['login/esqueci-senha'] = 'LoginController/esqueciSenha';
$route['login/logar'] = 'LoginController/logar';
$route['login/logout'] = 'LoginController/logout';
$route['login/alterar-senha'] = 'LoginController/updatePassword';

//Dashboard
$route['dashboard'] = 'admin/DashboardController';
$route['dashboard/arquivos'] = 'admin/ArquivosController';
$route['dashboard/arquivos/delete'] = 'admin/ArquivosController/delete';
$route['dashboard/arquivos/get'] = 'admin/ArquivosController/get';

$route['dashboard/pastas'] = 'admin/PastasController';
$route['dashboard/pastas/add'] = 'admin/PastasController/add';
$route['dashboard/pastas/get-permissoes'] = 'admin/PastasController/getPermissoes';
$route['dashboard/pastas/permissoes'] = 'admin/PastasController/permissoes';
$route['dashboard/pastas/get'] = 'admin/PastasController/get';
$route['dashboard/pastas/list'] = 'admin/PastasController/listJson';
$route['dashboard/pastas/delete'] = 'admin/PastasController/delete';
$route['dashboard/pastas/arquivos/(:any)'] = 'admin/PastasController/getArquivosBypasta/$1';

$route['dashboard/arquivos/add'] = 'admin/ArquivosController/add';
$route['dashboard/arquivos/delete'] = 'admin/ArquivosController/delete';
$route['dashboard/arquivos/new'] = 'admin/ArquivosController/newFile';
$route['dashboard/arquivos/save'] = 'admin/ArquivosController/save';

$route['dashboard/downloads'] = 'admin/DownloadsController';

$route['dashboard/usuarios'] = 'admin/UsuariosController';
$route['dashboard/usuarios/add'] = 'admin/UsuariosController/add';
$route['dashboard/usuarios/get'] = 'admin/UsuariosController/get';
$route['dashboard/usuarios/list'] = 'admin/UsuariosController/listJson';
$route['dashboard/usuarios/delete'] = 'admin/UsuariosController/delete';

//Downloads
$route['downloads/baixar'] = 'home/baixar';
$route['downloads/pasta/(:any)'] = 'home/pasta/$1';
$route['downloads/selecionados'] = 'home/selecionados';
$route['downloads/(:any)'] = 'home/downloads/$1';

//
$route['cadastrar'] = "cadastro/add";


/* End of file routes.php */
/* Location: ./application/config/routes.php */
