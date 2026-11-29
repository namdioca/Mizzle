<?php
class SuporteController extends Controller
{
    public function index(): void
    {
        $chamados = estaLogado() ? (new Suporte())->listarDoUsuario((int) usuarioLogado()['id_usuarios']) : [];
        $this->view('suporte/index', [
            'chamados' => $chamados,
            'categorias' => Suporte::CATEGORIAS,
            'antigo' => $_SESSION['suporte_antigo'] ?? ['assunto' => '', 'descricao' => '', 'categoria' => ''],
        ], ['titulo' => 'Suporte — Mizzle']);
        unset($_SESSION['suporte_antigo']);
    }

    public function criar(): void
    {
        $this->exigirLogin(url('suporte'));
        $assunto = trim($_POST['assunto'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $categoria = $_POST['categoria'] ?? '';

        if ($assunto === '' || $descricao === '' || !in_array($categoria, Suporte::CATEGORIAS, true)) {
            $_SESSION['suporte_antigo'] = compact('assunto', 'descricao', 'categoria');
            flash('erro', 'Preencha assunto, categoria e descrição.');
            redirecionar('suporte');
        }
        if (mb_strlen($assunto) > 150 || mb_strlen($descricao) > 5000) {
            $_SESSION['suporte_antigo'] = compact('assunto', 'descricao', 'categoria');
            flash('erro', 'Texto muito longo (assunto: até 150 caracteres; descrição: até 5000).');
            redirecionar('suporte');
        }

        $id = (new Suporte())->criar((int) usuarioLogado()['id_usuarios'], $assunto, $descricao, $categoria);
        flash('sucesso', 'Mensagem enviada! Nossa equipe responderá em breve.');
        redirecionar('suporte_chamado', ['id' => $id]);
    }

    public function chamado(): void
    {
        $this->exigirLogin();
        $modelo = new Suporte();
        $chamado = $modelo->buscar((int) ($_GET['id'] ?? 0), (int) usuarioLogado()['id_usuarios']);
        if (!$chamado) {
            $this->naoEncontrado('Chamado não encontrado.');
        }
        $this->view('suporte/chamado', [
            'chamado' => $chamado, 'mensagens' => $modelo->mensagens((int) $chamado['id_suporte']),
            'acaoResponder' => 'suporte_responder', 'voltar' => 'suporte',
        ], ['titulo' => 'Chamado #' . $chamado['id_suporte'] . ' — Mizzle']);
    }

    public function responder(): void
    {
        $this->exigirLogin();
        $modelo = new Suporte();
        $id = (int) ($_POST['id'] ?? 0);
        $chamado = $modelo->buscar($id, (int) usuarioLogado()['id_usuarios']);
        $texto = trim($_POST['mensagem'] ?? '');

        if (!$chamado) {
            $this->naoEncontrado('Chamado não encontrado.');
        }
        if ($chamado['status'] === 'Fechado') {
            flash('erro', 'Este chamado está fechado. Abra um novo chamado se precisar.');
        } elseif ($texto === '' || mb_strlen($texto) > 5000) {
            flash('erro', 'Escreva uma mensagem (até 5000 caracteres).');
        } else {
            $modelo->responder($id, (int) usuarioLogado()['id_usuarios'], $texto, false);
            flash('sucesso', 'Mensagem enviada!');
        }
        redirecionar('suporte_chamado', ['id' => $id]);
    }
}
