<?php

/**
 * BookWise - Server Entry Point
 * Este arquivo emula o comportamento de um servidor real para desenvolvimento.
 */

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// 1. Segurança: Evita acesso direto a arquivos sensíveis (.env, logs)
if (preg_match('/\.(?:png|jpg|jpeg|gif|css|js|pdf)$/', $uri)) {
    // Se for um arquivo estático que existe, o PHP retorna falso e o servidor serve o arquivo
    if (file_exists(__DIR__ . $uri)) {
        return false;
    }
}

// 2. Normalização: Remove barras extras no final da URL
$uri = rtrim($uri, '/');
if (empty($uri)) {
    $uri = '/';
}

// 3. Roteamento Simples (O modo correto sem Framework)
// Em vez de dar 'require' em tudo aqui, delegamos para um Controller ou Router
switch ($uri) {
    case '/':
    case '/index':
        require __DIR__ . '/public/index.php';
        break;

    case '/livro':
        require __DIR__ . '/livro.php';
        break;

    case '/login':
        require __DIR__ . '/controllers/auth/login.php';
        break;

    default:
        http_response_code(404);
        require __DIR__ . '/views/404.php';
        break;
}