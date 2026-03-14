<?php 

$pesquisa = $_REQUEST['pesquisar'] ?? '';

// Instanciamos o Model
$livroModel = new Livro();

// Buscamos os livros via Banco de Dados
$livros = $livroModel->todos($pesquisa);

$view = 'index';
require "view/template/app.php";