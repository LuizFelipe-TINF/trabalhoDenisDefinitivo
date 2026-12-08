<?php

class CategoriasController
{

    private $model;

    public function __construct()
    {
        AdminController::exigirLogin();
        $this->model = new Categoria();
    }

    private function validar(string $nome, string $descricao, int $id)
    {

        if ($nome === '' || mb_strlen($nome) > 80) {
            return 'Informe um nome com até 80 caracteres.';
        }

        if (mb_strlen($descricao) > 255) {
            return 'A descrição pode ter no máximo 255 caracteres.';
        }

        $existente = $this->model->buscarPorNome($nome);

        if ($existente && (int) $existente['id'] !== $id) {
            return 'Já existe uma categoria com este nome.';
        }

        return null;
    }

    private function buscarOuVoltar()
    {

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $categoria = $id ? $this->model->buscarPorId($id) : false;

        if (!$categoria) {
            AdminController::mensagem('erro', 'Categoria não encontrada.');
            header('Location: /los-pollos-tech/admin/categorias');
            exit;
        }

        return $categoria;
    }

    public function index()
    {

        $tituloPagina = 'Categorias';
        $descricao = 'Gerenciamento de categorias de produtos.';

        $categorias = $this->model->listar();

        require_once __DIR__ . '/../views/admin/categorias/index.php';
    }

    public function ver()
    {

        $categoria = $this->buscarOuVoltar();
        $totalProdutos = $this->model->contarProdutos($categoria['id']);

        $tituloPagina = $categoria['nome'];
        $descricao = 'Detalhes da categoria.';

        require_once __DIR__ . '/../views/admin/categorias/ver.php';
    }

    public function cadastrar()
    {

        $erro = null;
        $categoria = ['id' => 0, 'nome' => '', 'descricao' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            AdminController::validarCsrf();

            $categoria['nome'] = trim((string) filter_input(INPUT_POST, 'nome'));
            $categoria['descricao'] = trim((string) filter_input(INPUT_POST, 'descricao'));

            $erro = $this->validar($categoria['nome'], $categoria['descricao'], 0);

            if (!$erro) {
                $this->model->salvar($categoria['nome'], $categoria['descricao']);

                AdminController::mensagem('ok', 'Categoria cadastrada com sucesso.');
                header('Location: /los-pollos-tech/admin/categorias');
                exit;
            }
        }

        $tituloPagina = 'Cadastrar categoria';
        $descricao = 'Nova categoria de produtos.';

        require_once __DIR__ . '/../views/admin/categorias/form.php';
    }

    public function editar()
    {

        $erro = null;
        $categoria = $this->buscarOuVoltar();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            AdminController::validarCsrf();

            $categoria['nome'] = trim((string) filter_input(INPUT_POST, 'nome'));
            $categoria['descricao'] = trim((string) filter_input(INPUT_POST, 'descricao'));

            $erro = $this->validar($categoria['nome'], $categoria['descricao'], $categoria['id']);

            if (!$erro) {
                $this->model->atualizar($categoria['id'], $categoria['nome'], $categoria['descricao']);

                AdminController::mensagem('ok', 'Categoria atualizada com sucesso.');
                header('Location: /los-pollos-tech/admin/categorias');
                exit;
            }
        }

        $tituloPagina = 'Editar categoria';
        $descricao = 'Alterar dados da categoria.';

        require_once __DIR__ . '/../views/admin/categorias/form.php';
    }

    public function excluir()
    {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /los-pollos-tech/admin/categorias');
            exit;
        }

        AdminController::validarCsrf();

        $categoria = $this->buscarOuVoltar();

        if ($this->model->contarProdutos($categoria['id']) > 0) {
            AdminController::mensagem('erro', 'Não é possível excluir "' . $categoria['nome'] . '": existem produtos vinculados a ela. Mova ou exclua esses produtos antes.');
        } else {
            $this->model->excluir($categoria['id']);
            AdminController::mensagem('ok', 'Categoria excluída com sucesso.');
        }

        header('Location: /los-pollos-tech/admin/categorias');
        exit;
    }
}
