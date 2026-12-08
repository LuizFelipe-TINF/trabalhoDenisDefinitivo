<?php

require_once __DIR__ . '/../config/Database.php';

class Categoria
{

    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function listar()
    {

        $stnt = $this->db->query("SELECT categorias.*, COUNT(produtos.id) AS total_produtos FROM categorias LEFT JOIN produtos ON produtos.categoria_id = categorias.id GROUP BY categorias.id ORDER BY categorias.nome");

        return $stnt->fetchAll();
    }

    public function contar()
    {

        $stnt = $this->db->query("SELECT COUNT(*) FROM categorias");

        return (int) $stnt->fetchColumn();
    }

    public function buscarPorId(int $id)
    {

        $sql = "SELECT * FROM categorias WHERE id = :id";
        $stnt = $this->db->prepare($sql);

        $values = ["id" => $id];

        $stnt->execute($values);
        return $stnt->fetch();
    }

    public function buscarPorNome(string $nome)
    {

        $sql = "SELECT * FROM categorias WHERE nome = :nome";
        $stnt = $this->db->prepare($sql);

        $values = ["nome" => $nome];

        $stnt->execute($values);
        return $stnt->fetch();
    }

    public function contarProdutos(int $id)
    {

        $sql = "SELECT COUNT(*) FROM produtos WHERE categoria_id = :id";
        $stnt = $this->db->prepare($sql);

        $values = ["id" => $id];

        $stnt->execute($values);
        return (int) $stnt->fetchColumn();
    }

    public function salvar(string $nome, string $descricao)
    {

        $sql = "INSERT INTO categorias (nome, descricao, criado_em) VALUES (:nome, :descricao, NOW())";
        $stnt = $this->db->prepare($sql);
        $values = [

            "nome" => $nome,
            "descricao" => $descricao

        ];

        return $stnt->execute($values);
    }

    public function atualizar(int $id, string $nome, string $descricao)
    {

        $sql = "UPDATE categorias SET nome = :nome, descricao = :descricao WHERE id = :id";
        $stnt = $this->db->prepare($sql);
        $values = [

            "id" => $id,
            "nome" => $nome,
            "descricao" => $descricao

        ];

        return $stnt->execute($values);
    }

    public function excluir(int $id)
    {

        $sql = "DELETE FROM categorias WHERE id = :id";
        $stnt = $this->db->prepare($sql);

        $values = ["id" => $id];

        return $stnt->execute($values);
    }
}
