<?php

class UsuariosController
{

    private $model;

    public function __construct()
    {
        AdminController::exigirLogin();
        $this->model = new Usuario();
    }

    public static function validar(string $nome, $email, string $senha)
    {

        if ($nome === '' || mb_strlen($nome) > 100) {
            return 'Informe um nome com até 100 caracteres.';
        }

        if (!$email || mb_strlen($email) > 150) {
            return 'Informe um e-mail válido.';
        }

        if (mb_strlen($senha) < 8) {
            return 'A senha precisa ter pelo menos 8 caracteres.';
        }

        $usuarioModel = new Usuario();

        if ($usuarioModel->buscarPorEmail($email)) {
            return 'Já existe um usuário com este e-mail.';
        }

        return null;
    }

    public function index()
    {

        $tituloPagina = 'Usuários administrativos';
        $descricao = 'Gerenciamento de usuários do painel.';

        $usuarios = $this->model->listar();

        require_once __DIR__ . '/../views/admin/usuarios/index.php';
    }

    public function cadastrar()
    {

        $erro = null;
        $nome = '';
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            AdminController::validarCsrf();

            $nome = trim((string) filter_input(INPUT_POST, 'nome'));
            $email = trim((string) filter_input(INPUT_POST, 'email'));
            $senha = (string) filter_input(INPUT_POST, 'senha');
            $confirmacao = (string) filter_input(INPUT_POST, 'confirmacao');

            $erro = self::validar($nome, filter_var($email, FILTER_VALIDATE_EMAIL), $senha);

            if (!$erro && $senha !== $confirmacao) {
                $erro = 'A confirmação não confere com a senha.';
            }

            if (!$erro) {
                $this->model->salvar($nome, $email, $senha);

                AdminController::mensagem('ok', 'Usuário cadastrado com sucesso.');
                header('Location: /los-pollos-tech/admin/usuarios');
                exit;
            }
        }

        $tituloPagina = 'Cadastrar usuário';
        $descricao = 'Novo usuário administrativo.';

        require_once __DIR__ . '/../views/admin/usuarios/form.php';
    }
}
