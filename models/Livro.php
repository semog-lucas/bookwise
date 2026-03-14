<?php
// models/Livro.php

class Livro {
    private $db;

    public function __construct() {
        // Database deve estar disponível via require no functions.php
        $this->db = new Database();
    }

    public function todos($pesquisa = '') {
        if ($pesquisa) {
            return $this->db->query(
                "SELECT * FROM livros WHERE titulo ILIKE :p OR autor ILIKE :p", 
                ['p' => "%{$pesquisa}%"]
            )->fetchAll();
        }
        return $this->db->query("SELECT * FROM livros")->fetchAll();
    }

    // ADICIONE ESTE MÉTODO AQUI:
    public function buscar($id) {
        return $this->db->query(
            "SELECT * FROM livros WHERE id = :id", 
            ['id' => $id]
        )->fetch(); // Usamos fetch() porque queremos apenas UM registro, não uma lista
    }
}