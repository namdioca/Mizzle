<?php
class ContaController extends Controller
{
    public function index(): void
    {
        $this->exigirLogin();
        $id = (int) usuarioLogado()['id_usuarios'];
        $this->view('conta/index', [
            'usuario'  => (new Usuario())->buscarPorId($id),
            'endereco' => (new Endereco())->buscarPorUsuario($id),
            'erro'     => flash('erro_form'),
        ], ['titulo' => 'Minha conta | Mizzle', 'classeMain' => 'account-page-wrapper']);
    }

    /** Edita nome de usuário, e-mail, data de nascimento ou senha. */
    public function atualizar(): void
    {
        $this->exigirLogin();
        $id = (int) usuarioLogado()['id_usuarios'];
        $modelo = new Usuario();
        $campo = $_POST['campo'] ?? '';
        $valor = trim($_POST['valor'] ?? '');

        try {
            switch ($campo) {
                case 'nome_usuario':
                    if (!preg_match('/^[\w.\-]{3,50}$/u', $valor)) {
                        throw new RuntimeException('O nome de usuário deve ter de 3 a 50 caracteres (letras, números, ponto, hífen ou sublinhado).');
                    }
                    if ($modelo->campoEmUso('nome_usuario', $valor, $id)) {
                        throw new RuntimeException('Este nome de usuário já está em uso.');
                    }
                    break;
                case 'email':
                    $valor = mb_strtolower($valor);
                    if (!filter_var($valor, FILTER_VALIDATE_EMAIL) || mb_strlen($valor) > 100) {
                        throw new RuntimeException('Informe um e-mail válido.');
                    }
                    if ($modelo->campoEmUso('email', $valor, $id)) {
                        throw new RuntimeException('Este e-mail já está cadastrado.');
                    }
                    break;
                case 'data_nascimento':
                    if ($erro = AuthController::validarMaioridade($valor)) {
                        throw new RuntimeException($erro);
                    }
                    break;
                case 'senha':
                    $atual = $modelo->buscarPorId($id);
                    $nova = $_POST['nova_senha'] ?? '';
                    if (!password_verify($_POST['senha_atual'] ?? '', $atual['senha'])) {
                        throw new RuntimeException('A senha atual está incorreta.');
                    }
                    if (strlen($nova) < 8) {
                        throw new RuntimeException('A nova senha deve ter pelo menos 8 caracteres.');
                    }
                    if ($nova !== ($_POST['confirmar_senha'] ?? '')) {
                        throw new RuntimeException('As senhas não coincidem.');
                    }
                    $modelo->atualizarSenha($id, $nova);
                    flash('sucesso', 'Senha alterada com sucesso!');
                    redirecionar('conta');
                default:
                    throw new RuntimeException('Campo inválido.');
            }
            $modelo->atualizarCampo($id, $campo, $valor);
            $this->atualizarSessao($id);
            flash('sucesso', 'Alterado com sucesso!');
        } catch (RuntimeException $e) {
            flash('erro', $e->getMessage());
        }
        redirecionar('conta');
    }

    public function foto(): void
    {
        $this->exigirLogin();
        $id = (int) usuarioLogado()['id_usuarios'];
        try {
            $caminho = salvarImagemUpload('foto', 'public/uploads/avatares/', 'avatar_', 3);
            if ($caminho === null) {
                throw new RuntimeException('Por favor, selecione uma foto de imagem!');
            }
            $antiga = usuarioLogado()['foto_perfil'] ?? null;
            (new Usuario())->atualizarFoto($id, $caminho);
            if ($antiga && str_starts_with($antiga, 'public/uploads/avatares/') && is_file(BASE_PATH . '/' . $antiga)) {
                @unlink(BASE_PATH . '/' . $antiga);
            }
            $this->atualizarSessao($id);
            flash('sucesso', 'Foto de perfil atualizada com sucesso!');
        } catch (RuntimeException $e) {
            flash('erro', $e->getMessage());
        }
        redirecionar('conta');
    }

    public function endereco(): void
    {
        $this->exigirLogin();
        [$dados, $erro] = Endereco::lerPost();
        if ($erro) {
            flash('erro', $erro);
        } else {
            (new Endereco())->salvar((int) usuarioLogado()['id_usuarios'], $dados);
            flash('sucesso', 'Endereço salvo com sucesso!');
        }
        redirecionar('conta');
    }

    private function atualizarSessao(int $id): void
    {
        $u = (new Usuario())->buscarPorId($id);
        unset($u['senha']);
        $_SESSION['usuario'] = $u;
    }
}
