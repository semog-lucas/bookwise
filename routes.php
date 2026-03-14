<?php

// Captura a rota (ex: /livro) e remove as barras
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$controller = ($uri === '/' || $uri === '/index') ? 'index' : ltrim($uri, '/');

$path = "controllers/{$controller}.controller.php";

if (file_exists($path)) {
    require $path;
} else {
    http_response_code(404);
    echo "Página não encontrada!";
    exit;
}