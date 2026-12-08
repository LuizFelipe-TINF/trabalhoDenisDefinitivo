<?php

session_start();

spl_autoload_register(function ($class_name) {
    if (file_exists(__DIR__ . '/controllers/' . $class_name . '.php')) {
        require_once __DIR__ . '/controllers/' . $class_name . '.php';
    } elseif (file_exists(__DIR__ . '/models/' . $class_name . '.php')) {
        require_once __DIR__ . '/models/' . $class_name . '.php';
    }
});

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$basePath = '/los-pollos-tech';
if (strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}
if (empty($uri)) {
    $uri = '/';
}

$rotas = [

    '/'                   => ['controller' => 'HomeController',       'metodo' => 'index'],
    '/sobre'              => ['controller' => 'SobreController',      'metodo' => 'index'],
    '/equipe'             => ['controller' => 'EquipeController',     'metodo' => 'index'],

    '/servicos'           => ['controller' => 'ServicosController',   'metodo' => 'index'],
    '/servicos/ver'       => ['controller' => 'ServicosController',   'metodo' => 'ver'],

    '/relatorios'         => ['controller' => 'RelatoriosController', 'metodo' => 'index'],
    '/relatorios/ver'     => ['controller' => 'RelatoriosController', 'metodo' => 'ver'],
    '/relatorios/acesso'  => ['controller' => 'RelatoriosController', 'metodo' => 'acesso'],
    '/relatorios/sair'    => ['controller' => 'RelatoriosController', 'metodo' => 'sair'],

    '/contato'            => ['controller' => 'ContatoController',    'metodo' => 'index'],

    '/produtos'           => ['controller' => 'VitrineController',    'metodo' => 'index'],
    '/produtos/ver'       => ['controller' => 'VitrineController',    'metodo' => 'ver'],

    '/admin'                       => ['controller' => 'AdminController',      'metodo' => 'index'],
    '/admin/login'                 => ['controller' => 'AdminController',      'metodo' => 'login'],
    '/admin/primeiro-acesso'       => ['controller' => 'AdminController',      'metodo' => 'primeiroAcesso'],
    '/admin/sair'                  => ['controller' => 'AdminController',      'metodo' => 'sair'],

    '/admin/usuarios'              => ['controller' => 'UsuariosController',   'metodo' => 'index'],
    '/admin/usuarios/cadastrar'    => ['controller' => 'UsuariosController',   'metodo' => 'cadastrar'],

    '/admin/categorias'            => ['controller' => 'CategoriasController', 'metodo' => 'index'],
    '/admin/categorias/ver'        => ['controller' => 'CategoriasController', 'metodo' => 'ver'],
    '/admin/categorias/cadastrar'  => ['controller' => 'CategoriasController', 'metodo' => 'cadastrar'],
    '/admin/categorias/editar'     => ['controller' => 'CategoriasController', 'metodo' => 'editar'],
    '/admin/categorias/excluir'    => ['controller' => 'CategoriasController', 'metodo' => 'excluir'],

    '/admin/produtos'              => ['controller' => 'ProdutosController',   'metodo' => 'index'],
    '/admin/produtos/ver'          => ['controller' => 'ProdutosController',   'metodo' => 'ver'],
    '/admin/produtos/cadastrar'    => ['controller' => 'ProdutosController',   'metodo' => 'cadastrar'],
    '/admin/produtos/editar'       => ['controller' => 'ProdutosController',   'metodo' => 'editar'],
    '/admin/produtos/excluir'      => ['controller' => 'ProdutosController',   'metodo' => 'excluir'],

];

if (array_key_exists($uri, $rotas)) {
    $controllerName = $rotas[$uri]['controller'];
    $metodo = $rotas[$uri]['metodo'];

    $controller = new $controllerName();
    $controller->$metodo();
} else {
    http_response_code(404);
    require __DIR__ . '/views/404.php';
}
