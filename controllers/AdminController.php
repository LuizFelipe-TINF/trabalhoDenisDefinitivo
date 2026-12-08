<?php

class AdminController
{

    private $usuarioModel;
    private $categoriaModel;
    private $produtoModel;

    public function __construct()
    {
        $this->usuarioModel = new Usuario();
        $this->categoriaModel = new Categoria();
        $this->produtoModel = new Produto();
    }

    public static function exigirLogin()
    {

        if (empty($_SESSION['usuario_id'])) {
            self::mensagem('erro', 'Faça login para acessar a área administrativa.');
            header('Location: /los-pollos-tech/admin/login');
            exit;
        }

        if (time() - $_SESSION['ultimo_acesso'] > 1800) {
            unset($_SESSION['usuario_id'], $_SESSION['usuario_nome'], $_SESSION['ultimo_acesso']);
            self::mensagem('erro', 'Sua sessão expirou. Faça login novamente.');
            header('Location: /los-pollos-tech/admin/login');
            exit;
        }

        $_SESSION['ultimo_acesso'] = time();
    }

    public static function csrf()
    {

        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf'];
    }

    public static function validarCsrf()
    {

        $token = filter_input(INPUT_POST, 'csrf');

        if (!$token || !hash_equals(self::csrf(), $token)) {
            http_response_code(403);
            self::mensagem('erro', 'Formulário expirado ou inválido. Tente novamente.');
            header('Location: /los-pollos-tech/admin/login');
            exit;
        }
    }

    public static function mensagem(string $tipo, string $texto)
    {

        $_SESSION['mensagem'] = ['tipo' => $tipo, 'texto' => $texto];
    }

    public function index()
    {

        self::exigirLogin();

        $tituloPagina = 'Painel administrativo';
        $descricao = 'Área restrita da Los Pollos Hermanos Tech.';

        $totalProdutos = $this->produtoModel->contar();
        $totalCategorias = $this->categoriaModel->contar();
        $totalUsuarios = $this->usuarioModel->contar();

        require_once __DIR__ . '/../views/admin/index.php';
    }

    public function login()
    {

        if (!empty($_SESSION['usuario_id'])) {
            header('Location: /los-pollos-tech/admin');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            self::validarCsrf();

            $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
            $senha = (string) filter_input(INPUT_POST, 'senha');

            $usuario = $email ? $this->usuarioModel->buscarPorEmail($email) : false;

            if ($usuario && password_verify($senha, $usuario['senha'])) {

                session_regenerate_id(true);
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                $_SESSION['ultimo_acesso'] = time();

                self::mensagem('ok', 'Bem-vindo, ' . $usuario['nome'] . '.');
                header('Location: /los-pollos-tech/admin');
                exit;
            }

            self::mensagem('erro', 'E-mail ou senha incorretos.');
            header('Location: /los-pollos-tech/admin/login');
            exit;
        }

        $tituloPagina = 'Acesso administrativo';
        $descricao = 'Entrada restrita a funcionários autorizados.';

        $primeiroAcesso = $this->usuarioModel->contar() === 0;

        require_once __DIR__ . '/../views/admin/login.php';
    }

    public function primeiroAcesso()
    {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $this->usuarioModel->contar() > 0) {
            header('Location: /los-pollos-tech/admin/login');
            exit;
        }

        self::validarCsrf();

        $nome = trim((string) filter_input(INPUT_POST, 'nome'));
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $senha = (string) filter_input(INPUT_POST, 'senha');

        $erro = UsuariosController::validar($nome, $email, $senha);

        if ($erro) {
            self::mensagem('erro', $erro);
        } else {
            $this->usuarioModel->salvar($nome, $email, $senha);
            self::mensagem('ok', 'Administrador criado. Faça login para continuar.');
        }

        header('Location: /los-pollos-tech/admin/login');
        exit;
    }

    public function sair()
    {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            self::validarCsrf();

            unset($_SESSION['usuario_id'], $_SESSION['usuario_nome'], $_SESSION['ultimo_acesso'], $_SESSION['csrf']);
            session_regenerate_id(true);

            self::mensagem('ok', 'Você saiu da área administrativa.');
        }

        header('Location: /los-pollos-tech/admin/login');
        exit;
    }
}
