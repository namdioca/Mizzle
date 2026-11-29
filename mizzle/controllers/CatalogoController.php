<?php
/** Catálogo por faixa etária e resultados de busca. */
class CatalogoController extends Controller
{
    public function index(): void
    {
        $faixa = $_GET['faixa'] ?? '';
        $faixa = isset(FAIXAS[$faixa]) ? $faixa : '';
        $q = mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 60);

        $jogos = (new Jogo())->listar(['faixa' => $faixa, 'busca' => $q]);

        if ($q !== '') {
            $titulo = 'Resultados para "' . $q . '"';
        } elseif ($faixa !== '') {
            $titulo = 'Jogos para ' . faixaLabel($faixa);
        } else {
            $titulo = 'Todos os jogos';
        }

        $this->view('catalogo/index', [
            'tituloPagina' => $titulo,
            'grupos'       => Jogo::agruparPorCategoria($jogos),
            'total'        => count($jogos),
        ], ['titulo' => $titulo . ' — Mizzle', 'navIdade' => true, 'faixaAtiva' => $faixa]);
    }
}
