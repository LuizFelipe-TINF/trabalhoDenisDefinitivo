<?php

class ProdutosController
{

    private $model;
    private $categoriaModel;

    public function __construct()
    {
        AdminController::exigirLogin();
        $this->model = new Produto();
        $this->categoriaModel = new Categoria();
    }

    private function lerFormulario(array $produto)
    {

        $produto['categoria_id'] = (int) filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT);
        $produto['nome'] = trim((string) filter_input(INPUT_POST, 'nome'));
        $produto['descricao'] = trim((string) filter_input(INPUT_POST, 'descricao'));
        $produto['preco'] = str_replace(',', '.', trim((string) filter_input(INPUT_POST, 'preco')));

        return $produto;
    }

    private function validar(array $produto)
    {

        if ($produto['nome'] === '' || mb_strlen($produto['nome']) > 120) {
            return 'Informe um nome com até 120 caracteres.';
        }

        if ($produto['descricao'] === '' || mb_strlen($produto['descricao']) > 5000) {
            return 'Informe uma descrição com até 5000 caracteres.';
        }

        $preco = filter_var($produto['preco'], FILTER_VALIDATE_FLOAT);

        if ($preco === false || $preco < 0 || $preco > 99999999) {
            return 'Informe um preço válido.';
        }

        if (!$this->categoriaModel->buscarPorId($produto['categoria_id'])) {
            return 'Escolha uma categoria válida.';
        }

        return null;
    }

    private function enviarImagem(&$erro)
    {

        $arquivo = $_FILES['imagem'] ?? null;

        if (!$arquivo || $arquivo['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($arquivo['error'] !== UPLOAD_ERR_OK) {
            $erro = 'Não foi possível enviar a imagem. Verifique o tamanho do arquivo.';
            return null;
        }

        if ($arquivo['size'] > 2 * 1024 * 1024) {
            $erro = 'A imagem deve ter no máximo 2 MB.';
            return null;
        }

        $tipos = [
            'image/jpeg' => ['jpg', 'jpeg'],
            'image/png' => ['png'],
            'image/webp' => ['webp']
        ];

        $extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($arquivo['tmp_name']);

        if (!isset($tipos[$mime]) || !in_array($extensao, $tipos[$mime]) || !getimagesize($arquivo['tmp_name'])) {
            $erro = 'Envie uma imagem JPG, PNG ou WEBP válida.';
            return null;
        }

        $caminho = 'views/img/produtos/' . bin2hex(random_bytes(16)) . '.' . $extensao;

        if (!move_uploaded_file($arquivo['tmp_name'], __DIR__ . '/../' . $caminho)) {
            $erro = 'Não foi possível salvar a imagem.';
            return null;
        }

        return $caminho;
    }

    private function apagarImagem($caminho)
    {

        if ($caminho && is_file(__DIR__ . '/../' . $caminho)) {
            unlink(__DIR__ . '/../' . $caminho);
        }
    }

    private function buscarOuVoltar()
    {

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $produto = $id ? $this->model->buscarPorId($id) : false;

        if (!$produto) {
            AdminController::mensagem('erro', 'Produto não encontrado.');
            header('Location: /los-pollos-tech/admin/produtos');
            exit;
        }

        return $produto;
    }

    public function index()
    {

        $tituloPagina = 'Produtos';
        $descricao = 'Gerenciamento de produtos da vitrine.';

        $produtos = $this->model->listar();

        require_once __DIR__ . '/../views/admin/produtos/index.php';
    }

    public function ver()
    {

        $produto = $this->buscarOuVoltar();

        $tituloPagina = $produto['nome'];
        $descricao = 'Detalhes do produto.';

        require_once __DIR__ . '/../views/admin/produtos/ver.php';
    }

    public function cadastrar()
    {

        $erro = null;
        $produto = ['id' => 0, 'categoria_id' => 0, 'nome' => '', 'descricao' => '', 'preco' => '', 'imagem' => null];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            AdminController::validarCsrf();

            $produto = $this->lerFormulario($produto);
            $erro = $this->validar($produto);

            if (!$erro) {
                $produto['imagem'] = $this->enviarImagem($erro);
            }

            if (!$erro) {
                $this->model->salvar($produto['categoria_id'], $produto['nome'], $produto['descricao'], $produto['preco'], $produto['imagem']);

                AdminController::mensagem('ok', 'Produto cadastrado com sucesso.');
                header('Location: /los-pollos-tech/admin/produtos');
                exit;
            }
        }

        $tituloPagina = 'Cadastrar produto';
        $descricao = 'Novo produto da vitrine.';
        $categorias = $this->categoriaModel->listar();

        require_once __DIR__ . '/../views/admin/produtos/form.php';
    }

    public function editar()
    {

        $erro = null;
        $produto = $this->buscarOuVoltar();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            AdminController::validarCsrf();

            $produto = $this->lerFormulario($produto);
            $erro = $this->validar($produto);
            $novaImagem = null;

            if (!$erro) {
                $novaImagem = $this->enviarImagem($erro);
            }

            if (!$erro) {
                $imagemAntiga = $produto['imagem'];

                if ($novaImagem) {
                    $produto['imagem'] = $novaImagem;
                }

                $this->model->atualizar($produto['id'], $produto['categoria_id'], $produto['nome'], $produto['descricao'], $produto['preco'], $produto['imagem']);

                if ($novaImagem) {
                    $this->apagarImagem($imagemAntiga);
                }

                AdminController::mensagem('ok', 'Produto atualizado com sucesso.');
                header('Location: /los-pollos-tech/admin/produtos');
                exit;
            }
        }

        $tituloPagina = 'Editar produto';
        $descricao = 'Alterar dados do produto.';
        $categorias = $this->categoriaModel->listar();

        require_once __DIR__ . '/../views/admin/produtos/form.php';
    }

    public function excluir()
    {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /los-pollos-tech/admin/produtos');
            exit;
        }

        AdminController::validarCsrf();

        $produto = $this->buscarOuVoltar();

        $this->model->excluir($produto['id']);
        $this->apagarImagem($produto['imagem']);

        AdminController::mensagem('ok', 'Produto excluído com sucesso.');
        header('Location: /los-pollos-tech/admin/produtos');
        exit;
    }
}
