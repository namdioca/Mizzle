<?php


require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/core/helpers.php';

spl_autoload_register(function (string $classe): void {
    foreach (['core', 'controllers', 'models', 'services'] as $pasta) {
        $arquivo = __DIR__ . "/$pasta/$classe.php";
        if (is_file($arquivo)) {
            require_once $arquivo;
            return;
        }
    }
});

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

set_exception_handler(function (Throwable $e): void {
    error_log('[Mizzle] ' . $e);
    http_response_code(500);
    $detalhe = getenv('MIZZLE_DEBUG') ? $e->getMessage() : null;
    require __DIR__ . '/views/erros/500.php';
});

$router = new Router(require __DIR__ . '/config/routes.php');
$router->despachar();
