<?php
/** Classe base dos controllers: renderização de views, redirecionamento e proteção de rotas. */
abstract class Controller
{
    /** Renderiza views/<nome>.php dentro do layout principal (cabeçalho + rodapé). */
    protected function view(string $nome, array $dados = [], array $layout = []): void
    {
        $layout += [
            'titulo'         => 'Mizzle — jogos divertidos para crianças',
            'navIdade'       => false,   // mostra a barra "Jogos 0–5 | 6–8 | 9–12 | Minha Biblioteca"
            'faixaAtiva'     => null,
            'classeMain'     => '',
            'descricao'      => 'Mizzle: jogos pagos, seguros e divertidos para crianças de 0 a 12 anos.',
        ];
        $layout['carrinhoQtd'] = estaLogado() ? (new Carrinho())->quantidade((int) usuarioLogado()['id_usuarios']) : 0;
        $layout['flashOk']     = flash('sucesso');
        $layout['flashErro']   = flash('erro');

        extract($dados, EXTR_SKIP);
        ob_start();
        require BASE_PATH . '/views/' . $nome . '.php';
        $conteudo = ob_get_clean();

        extract($layout, EXTR_SKIP);
        require BASE_PATH . '/views/layouts/main.php';
    }

    protected function json(array $dados, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($dados, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function ehPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /** Exige usuário logado. $voltarPara: página para onde voltar depois do login. */
    protected function exigirLogin(?string $voltarPara = null): void
    {
        if (!estaLogado()) {
            $destino = urlInternaSegura($voltarPara)
                ?? ($_SERVER['REQUEST_METHOD'] === 'GET' ? urlInternaSegura(basename($_SERVER['SCRIPT_NAME']) . '?' . ($_SERVER['QUERY_STRING'] ?? '')) : null);
            if ($destino) {
                $_SESSION['depois_login'] = $destino;
            }
            flash('erro', 'Entre na sua conta para continuar.');
            redirecionar('login');
        }
    }

    protected function exigirAdmin(): void
    {
        $this->exigirLogin();
        if (!ehAdmin()) {
            http_response_code(403);
            flash('erro', 'Acesso restrito a administradores.');
            redirecionar('home');
        }
    }

    protected function naoEncontrado(string $mensagem = 'Esta página não existe.'): void
    {
        http_response_code(404);
        $this->view('erros/404', ['mensagem' => $mensagem], ['titulo' => 'Página não encontrada — Mizzle']);
        exit;
    }
}
