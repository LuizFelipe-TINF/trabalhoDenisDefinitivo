<?php

class VitrineController
{

    private $model;
    private $categoriaModel;

    public function __construct()
    {
        $this->model = new Produto();
        $this->categoriaModel = new Categoria();
    }

    public function index()
    {

        $tituloPagina = 'Produtos';
        $descricao = 'Equipamentos e pacotes da Los Pollos Hermanos Tech.';

        $categorias = $this->categoriaModel->listar();
        $categoriaId = filter_input(INPUT_GET, 'categoria', FILTER_VALIDATE_INT);
        $categoriaAtual = $categoriaId ? $this->categoriaModel->buscarPorId($categoriaId) : false;

        if ($categoriaAtual) {
            $produtos = $this->model->listarPorCategoria($categoriaAtual['id']);
        } else {
            $produtos = $this->model->listar();
        }

        require_once __DIR__ . '/../views/produtos/index.php';
    }

    public function ver()
    {

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $produto = $id ? $this->model->buscarPorId($id) : false;

        if (!$produto) {
            http_response_code(404);
            require __DIR__ . '/../views/404.php';
            return;
        }

        $tituloPagina = $produto['nome'];
        $descricao = mb_strimwidth($produto['descricao'], 0, 155, '...');

        require_once __DIR__ . '/../views/produtos/ver.php';
    }
}
