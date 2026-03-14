<?php 

// 1. Captura o ID da URL (ex: /livro?id=1)
$id = $_GET['id'] ?? null;

// 2. Se não houver ID, redireciona para a home
if (!$id) {
    header('Location: /');
    exit;
}

// 3. Instancia o Model e busca o livro específico no banco
$livroModel = new Livro();
$livro = $livroModel->buscar($id);

// 4. Se o banco não retornar nada (ID não existe), erro 404
if (!$livro) {
    http_response_code(404);
    echo "Livro não encontrado no sistema.";
    exit;
}

$view = 'livro';
require "view/template/app.php";