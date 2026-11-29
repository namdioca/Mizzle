<?php
/** Roteador simples: index.php?page=NOME  →  [Controller, método]. */
class Router
{
    private array $rotas = [];

    public function __construct(array $rotas)
    {
        $this->rotas = $rotas;
    }

    public function despachar(): void
    {
        $pagina = $_GET['page'] ?? 'home';
        $rota = is_string($pagina) ? ($this->rotas[$pagina] ?? null) : null;

        if ($rota === null) {
            http_response_code(404);
            $c = new HomeController();
            $c->erro404();
            return;
        }

        [$classe, $metodo, $verbos] = $rota + [2 => ['GET']];

        if (!in_array($_SERVER['REQUEST_METHOD'], $verbos, true)) {
            http_response_code(405);
            header('Allow: ' . implode(', ', $verbos));
            exit('Método não permitido.');
        }

        // Toda requisição que altera dados precisa do token CSRF do formulário.
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $enviado = $_POST['_csrf'] ?? '';
            if (!is_string($enviado) || !hash_equals($_SESSION['csrf'] ?? '', $enviado)) {
                http_response_code(419);
                flash('erro', 'Sua sessão expirou. Tente novamente.');
                redirecionar('home');
            }
        }

        (new $classe())->$metodo();
    }
}
