<?php

require_once __DIR__ . '/../config/Database.php';

class Usuario
{

    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function listar()
    {

        $stnt = $this->db->query("SELECT id, nome, email, criado_em FROM usuarios ORDER BY nome");

        return $stnt->fetchAll();
    }

    public function contar()
    {

        $stnt = $this->db->query("SELECT COUNT(*) FROM usuarios");

        return (int) $stnt->fetchColumn();
    }

    public function buscarPorEmail(string $email)
    {

        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $stnt = $this->db->prepare($sql);

        $values = ["email" => $email];

        $stnt->execute($values);
        return $stnt->fetch();
    }

    public function salvar(string $nome, string $email, string $senha)
    {

        $sql = "INSERT INTO usuarios (nome, email, senha, criado_em) VALUES (:nome, :email, :senha, NOW())";
        $stnt = $this->db->prepare($sql);
        $values = [

            "nome" => $nome,
            "email" => $email,
            "senha" => password_hash($senha, PASSWORD_DEFAULT)

        ];

        return $stnt->execute($values);
    }
}
