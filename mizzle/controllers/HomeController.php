<?php
class HomeController extends Controller
{
    public function index(): void
    {
        $todos = (new Jogo())->listar();
        $destaque = array_values(array_filter($todos, fn ($j) => $j['destaque']));
        if (!$destaque) {
            $destaque = array_slice($todos, 0, 4);
        }

        $this->view('home/index', [
            'destaque' => $destaque,
            'grupos'   => Jogo::agruparPorCategoria($todos),
        ], ['navIdade' => true]);
    }

    public function erro404(): void
    {
        $this->naoEncontrado();
    }
}
