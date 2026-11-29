<?php
class AdminController extends Controller
{
    private function painel(string $view, array $dados, string $aba, string $titulo): void
    {
        $this->view($view, $dados + ['aba' => $aba], ['titulo' => $titulo . ' — Painel Mizzle']);
    }

    /* ---------------- Jogos ---------------- */

    public function jogos(): void
    {
        $this->exigirAdmin();
        $modelo = new Jogo();
        $editando = isset($_GET['editar']) ? $modelo->buscarPorId((int) $_GET['editar'], false) : null;
        $this->painel('admin/jogos', [
            'jogos' => $modelo->listarTodosAdmin(), 'editando' => $editando,
            'antigo' => $_SESSION['admin_antigo'] ?? null,
        ], 'jogos', 'Jogos');
        unset($_SESSION['admin_antigo']);
    }

    public function salvarJogo(): void
    {
        $this->exigirAdmin();
        $id = (int) ($_POST['id'] ?? 0) ?: null;
        $d = [
            'titulo'        => trim($_POST['nome'] ?? ''),
            'categoria'     => $_POST['categoria'] ?? '',
            'descricao'     => trim($_POST['descricao'] ?? ''),
            'faixa'         => $_POST['faixa'] ?? '',
            'desenvolvedor' => trim($_POST['desenvolvedor'] ?? ''),
            'preco'         => str_replace(',', '.', trim($_POST['preco'] ?? '')),
            'destaque'      => !empty($_POST['destaque']) ? 1 : 0,
            'imagem'        => null,
        ];

        $erro = null;
        if ($d['titulo'] === '' || $d['categoria'] === '' || $d['faixa'] === '' || $d['descricao'] === '' || $d['desenvolvedor'] === '') {
            $erro = 'Preencha nome, categoria, descrição, faixa etária e desenvolvedor.';
        } elseif (!isset(FAIXAS[$d['faixa']])) {
            $erro = 'Faixa etária inválida.';
        } elseif (!is_numeric($d['preco']) || (float) $d['preco'] < 0 || (float) $d['preco'] > 99999) {
            $erro = 'Informe um preço válido.';
        } elseif (mb_strlen($d['titulo']) > 100 || mb_strlen($d['descricao']) > 500 || mb_strlen($d['desenvolvedor']) > 50) {
            $erro = 'Texto muito longo (nome: 100, descrição: 500, desenvolvedor: 50 caracteres).';
        }

        if (!$erro) {
            try {
                $d['imagem'] = salvarImagemUpload('capa', 'public/uploads/capas/', 'capa_');
                $d['preco'] = (float) $d['preco'];
                (new Jogo())->salvar($id, $d);
                flash('sucesso', $id ? 'Jogo atualizado!' : 'Jogo publicado com sucesso!');
                redirecionar('admin');
            } catch (RuntimeException | InvalidArgumentException $e) {
                $erro = $e->getMessage();
            }
        }

        $_SESSION['admin_antigo'] = $_POST;
        flash('erro', $erro);
        $id ? redirecionar('admin', ['editar' => $id]) : redirecionar('admin');
    }

    public function removerJogo(): void
    {
        $this->exigirAdmin();
        $resultado = (new Jogo())->remover((int) ($_POST['id'] ?? 0));
        flash('sucesso', $resultado === 'oculto'
            ? 'Esse jogo já foi vendido, então foi apenas removido do catálogo (as bibliotecas dos clientes continuam intactas).'
            : 'Jogo excluído.');
        redirecionar('admin');
    }

    /* ---------------- Usuários ---------------- */

    public function usuarios(): void
    {
        $this->exigirAdmin();
        $this->painel('admin/usuarios', ['usuarios' => (new Usuario())->listarTodos()], 'usuarios', 'Usuários');
    }

    public function statusUsuario(): void
    {
        $this->exigirAdmin();
        try {
            (new Usuario())->definirStatus((int) ($_POST['id'] ?? 0), $_POST['status'] ?? '');
            flash('sucesso', 'Status do usuário atualizado.');
        } catch (InvalidArgumentException $e) {
            flash('erro', $e->getMessage());
        }
        redirecionar('admin_usuarios');
    }

    /* ---------------- Pedidos ---------------- */

    public function pedidos(): void
    {
        $this->exigirAdmin();
        $this->painel('admin/pedidos', ['pedidos' => (new Pedido())->listarTodos()], 'pedidos', 'Pedidos');
    }

    /* ---------------- Suporte ---------------- */

    public function suporte(): void
    {
        $this->exigirAdmin();
        $this->painel('admin/suporte', ['chamados' => (new Suporte())->listarTodos()], 'suporte', 'Suporte');
    }

    public function chamado(): void
    {
        $this->exigirAdmin();
        $modelo = new Suporte();
        $chamado = $modelo->buscar((int) ($_GET['id'] ?? 0));
        if (!$chamado) {
            $this->naoEncontrado('Chamado não encontrado.');
        }
        $this->painel('admin/chamado', [
            'chamado' => $chamado, 'mensagens' => $modelo->mensagens((int) $chamado['id_suporte']),
            'statusOpcoes' => Suporte::STATUS,
        ], 'suporte', 'Chamado #' . $chamado['id_suporte']);
    }

    public function responderChamado(): void
    {
        $this->exigirAdmin();
        $modelo = new Suporte();
        $id = (int) ($_POST['id'] ?? 0);
        $chamado = $modelo->buscar($id);
        if (!$chamado) {
            $this->naoEncontrado('Chamado não encontrado.');
        }

        // Responder deixa o chamado "Pendente" (aguardando o usuário), a menos que o admin escolha outro status.
        $texto = trim($_POST['mensagem'] ?? '');
        if ($texto !== '') {
            $modelo->responder($id, (int) usuarioLogado()['id_usuarios'], mb_substr($texto, 0, 5000), true);
        }
        $novoStatus = $_POST['status'] ?? '';
        if (in_array($novoStatus, Suporte::STATUS, true) && $novoStatus !== $chamado['status']) {
            $modelo->definirStatus($id, $novoStatus);
        }
        flash('sucesso', 'Chamado atualizado.');
        redirecionar('admin_chamado', ['id' => $id]);
    }

    public function confirmarPedido(): void
    {
        $this->exigirAdmin();
        flash((new Pedido())->confirmarPagamento((int) ($_POST['id'] ?? 0)) ? 'sucesso' : 'erro',
              'Pagamento confirmado e jogos liberados.');
        redirecionar('admin_pedidos');
    }
}
