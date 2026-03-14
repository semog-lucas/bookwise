<?php

class Database {
    private $pdo;

    public function __construct() {
        // Configuramos os dados que você usou no seu projeto Laravel/Postgres
        $host = '127.0.0.1';
        $db   = 'esmeralda_admin';
        $user = 'postgres';
        $pass = 'root';
        $port = "5432";

        $dsn = "pgsql:host=$host;port=$port;dbname=$db";

        try {
            $this->pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            die("Erro na conexão com o banco: " . $e->getMessage());
        }
    }

    public function query($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}