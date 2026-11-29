<?php
class JogoController extends Controller
{
    public function detalhe(): void
    {
        $jogo = (new Jogo())->buscarPorId((int) ($_GET['id'] ?? 0));
        if (!$jogo) {
            $this->naoEncontrado('Jogo não encontrado. Parece que esse jogo não está disponível no nosso catálogo.');
        }

        $possui = estaLogado() && (new Biblioteca())->possui((int) usuarioLogado()['id_usuarios'], (int) $jogo['id_jogos']);

        $this->view('jogo/detalhe', ['jogo' => $jogo, 'possui' => $possui], [
            'titulo' => $jogo['titulo'] . ' — Mizzle',
            'descricao' => mb_substr($jogo['descricao'], 0, 150),
        ]);
    }
}
