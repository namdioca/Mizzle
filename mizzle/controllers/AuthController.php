<?php
class AuthController extends Controller
{
    public function login(): void
    {
        if (estaLogado()) {
            redirecionar('home');
        }
        $erro = null;
        $identificador = '';

        if ($this->ehPost()) {
            $identificador = trim($_POST['identificador'] ?? '');
            $senha = $_POST['senha'] ?? '';
            $usuario = (new Usuario())->buscarPorLogin($identificador);

            if (!$usuario || !password_verify($senha, $usuario['senha'])) {
                $erro = 'Usuário ou senha inválidos.';
            } elseif ($usuario['status'] !== 'ativo') {
                $erro = 'Sua conta está ' . $usuario['status'] . '. Procure o suporte da Mizzle.';
            } else {
                $this->iniciarSessao($usuario, !empty($_POST['lembrar']));
                $destino = urlInternaSegura($_SESSION['depois_login'] ?? null);
                unset($_SESSION['depois_login']);
                flash('sucesso', 'Login realizado com sucesso!');
                header('Location: ' . ($destino ?? url('home')));
                exit;
            }
        }

        $this->view('auth/login', ['erro' => $erro, 'identificador' => $identificador], ['titulo' => 'Entrar — Mizzle']);
    }

    public function cadastro(): void
    {
        if (estaLogado()) {
            redirecionar('home');
        }
        $erro = null;
        $d = ['usuario' => '', 'email' => '', 'nascimento' => ''];

        if ($this->ehPost()) {
            $d['usuario'] = trim($_POST['usuario'] ?? '');
            $d['email'] = mb_strtolower(trim($_POST['email'] ?? ''));
            $d['nascimento'] = trim($_POST['nascimento'] ?? '');
            $senha = $_POST['senha'] ?? '';
            $confirma = $_POST['confirmarSenha'] ?? '';
            $modelo = new Usuario();

            if (!preg_match('/^[\w.\-]{3,50}$/u', $d['usuario'])) {
                $erro = 'O nome de usuário deve ter de 3 a 50 caracteres (letras, números, ponto, hífen ou sublinhado).';
            } elseif (!filter_var($d['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($d['email']) > 100) {
                $erro = 'Informe um e-mail válido.';
            } elseif (strlen($senha) < 8) {
                $erro = 'A senha deve ter pelo menos 8 caracteres.';
            } elseif ($senha !== $confirma) {
                $erro = 'As senhas não coincidem.';
            } elseif (($erroData = self::validarMaioridade($d['nascimento'])) !== null) {
                $erro = $erroData;
            } elseif (empty($_POST['termos'])) {
                $erro = 'É preciso aceitar os termos de uso da Mizzle.';
            } elseif ($modelo->campoEmUso('email', $d['email'])) {
                $erro = 'Este e-mail já está cadastrado.';
            } elseif ($modelo->campoEmUso('nome_usuario', $d['usuario'])) {
                $erro = 'Este nome de usuário já está em uso.';
            } else {
                $modelo->criar($d['usuario'], $d['email'], $senha, $d['nascimento']);
                flash('sucesso', 'Conta criada! Faça login para continuar.');
                redirecionar('login');
            }
        }

        $this->view('auth/cadastro', ['erro' => $erro, 'd' => $d], ['titulo' => 'Criar conta — Mizzle']);
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        session_start();
        flash('sucesso', 'Você saiu da sua conta.');
        redirecionar('home');
    }

    private function iniciarSessao(array $usuario, bool $lembrar): void
    {
        session_regenerate_id(true);
        unset($usuario['senha']);
        $_SESSION['usuario'] = $usuario;
        if ($lembrar) {
            $p = session_get_cookie_params();
            setcookie(session_name(), session_id(), [
                'expires' => time() + 30 * 86400, 'path' => $p['path'], 'domain' => $p['domain'],
                'secure' => $p['secure'], 'httponly' => true, 'samesite' => 'Lax',
            ]);
        }
    }

    /** A conta é do responsável: precisa ser uma data válida, no passado, de alguém com 18+ anos. */
    public static function validarMaioridade(string $data): ?string
    {
        $dt = DateTime::createFromFormat('Y-m-d', $data);
        if (!$dt || $dt->format('Y-m-d') !== $data) {
            return 'Informe uma data de nascimento válida.';
        }
        $idade = $dt->diff(new DateTime('today'));
        if ($dt > new DateTime('today') || $idade->y > 120) {
            return 'Informe uma data de nascimento válida.';
        }
        if ($idade->y < 18) {
            return 'A conta deve ser criada por um responsável maior de 18 anos.';
        }
        return null;
    }
}
