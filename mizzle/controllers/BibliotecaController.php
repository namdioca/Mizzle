<?php
class BibliotecaController extends Controller
{
    public function index(): void
    {
        $this->exigirLogin();
        $this->view('biblioteca/index', [
            'jogos' => (new Biblioteca())->jogosDoUsuario((int) usuarioLogado()['id_usuarios']),
        ], ['titulo' => 'Minha Biblioteca — Mizzle', 'navIdade' => true, 'classeMain' => 'library-container']);
    }

    public function jogar(): void
    {
        $this->exigirLogin();
        $jogo = (new Biblioteca())->jogoDoUsuario((int) usuarioLogado()['id_usuarios'], (int) ($_GET['id'] ?? 0));
        if (!$jogo) {
            flash('erro', 'Esse jogo não está na sua biblioteca.');
            redirecionar('biblioteca');
        }
        $this->view('biblioteca/jogar', ['jogo' => $jogo], ['titulo' => $jogo['titulo'] . ' — Mizzle']);
    }
}
