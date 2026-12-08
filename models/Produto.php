<?php

require_once __DIR__ . '/../config/Database.php';

class Produto
{

    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function listar()
    {

        $stnt = $this->db->query("SELECT produtos.*, categorias.nome AS categoria FROM produtos INNER JOIN categorias ON categorias.id = produtos.categoria_id ORDER BY produtos.criado_em DESC");

        return $stnt->fetchAll();
    }

    public function listarPorCategoria(int $categoriaId)
    {

        $sql = "SELECT produtos.*, categorias.nome AS categoria FROM produtos INNER JOIN categorias ON categorias.id = produtos.categoria_id WHERE produtos.categoria_id = :categoria_id ORDER BY produtos.criado_em DESC";
        $stnt = $this->db->prepare($sql);

        $values = ["categoria_id" => $categoriaId];

        $stnt->execute($values);
        return $stnt->fetchAll();
    }

    public function contar()
    {

        $stnt = $this->db->query("SELECT COUNT(*) FROM produtos");

        return (int) $stnt->fetchColumn();
    }

    public function buscarPorId(int $id)
    {

        $sql = "SELECT produtos.*, categorias.nome AS categoria FROM produtos INNER JOIN categorias ON categorias.id = produtos.categoria_id WHERE produtos.id = :id";
        $stnt = $this->db->prepare($sql);

        $values = ["id" => $id];

        $stnt->execute($values);
        return $stnt->fetch();
    }

    public function salvar(int $categoriaId, string $nome, string $descricao, string $preco, $imagem)
    {

        $sql = "INSERT INTO produtos (categoria_id, nome, descricao, preco, imagem, criado_em) VALUES (:categoria_id, :nome, :descricao, :preco, :imagem, NOW())";
        $stnt = $this->db->prepare($sql);
        $values = [

            "categoria_id" => $categoriaId,
            "nome" => $nome,
            "descricao" => $descricao,
            "preco" => $preco,
            "imagem" => $imagem

        ];

        return $stnt->execute($values);
    }

    public function atualizar(int $id, int $categoriaId, string $nome, string $descricao, string $preco, $imagem)
    {

        $sql = "UPDATE produtos SET categoria_id = :categoria_id, nome = :nome, descricao = :descricao, preco = :preco, imagem = :imagem WHERE id = :id";
        $stnt = $this->db->prepare($sql);
        $values = [

            "id" => $id,
            "categoria_id" => $categoriaId,
            "nome" => $nome,
            "descricao" => $descricao,
            "preco" => $preco,
            "imagem" => $imagem

        ];

        return $stnt->execute($values);
    }

    public function excluir(int $id)
    {

        $sql = "DELETE FROM produtos WHERE id = :id";
        $stnt = $this->db->prepare($sql);

        $values = ["id" => $id];

        return $stnt->execute($values);
    }
}
