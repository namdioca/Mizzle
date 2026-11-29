<?php
class CarrinhoController extends Controller
{
    public function index(): void
    {
        $this->exigirLogin();
        $itens = (new Carrinho())->itens((int) usuarioLogado()['id_usuarios']);
        $this->view('carrinho/index', ['itens' => $itens, 'total' => Carrinho::total($itens)], ['titulo' => 'Carrinho — Mizzle']);
    }

    public function adicionar(): void
    {
        $idJogo = (int) ($_POST['jogo_id'] ?? 0);
        $voltar = urlInternaSegura($_POST['voltar'] ?? null) ?? url('jogo', ['id' => $idJogo]);
        $this->exigirLogin($voltar);

        $idUsuario = (int) usuarioLogado()['id_usuarios'];
        $jogo = (new Jogo())->buscarPorId($idJogo);

        if (!$jogo) {
            flash('erro', 'Jogo não encontrado.');
            redirecionar('home');
        }
        if ((new Biblioteca())->possui($idUsuario, $idJogo)) {
            flash('erro', 'Você já possui "' . $jogo['titulo'] . '" na sua biblioteca.');
            header('Location: ' . $voltar);
            exit;
        }

        (new Carrinho())->adicionar($idUsuario, $idJogo);
        if (!empty($_POST['comprar_agora'])) {
            redirecionar('carrinho');
        }
        flash('sucesso', 'Jogo adicionado ao carrinho!');
        header('Location: ' . $voltar);
        exit;
    }

    public function quantidade(): void
    {
        $this->exigirLogin();
        (new Carrinho())->definirQuantidade((int) usuarioLogado()['id_usuarios'], (int) ($_POST['jogo_id'] ?? 0), (int) ($_POST['qtd'] ?? 0));
        redirecionar('carrinho');
    }

    public function remover(): void
    {
        $this->exigirLogin();
        (new Carrinho())->definirQuantidade((int) usuarioLogado()['id_usuarios'], (int) ($_POST['jogo_id'] ?? 0), 0);
        redirecionar('carrinho');
    }
}
