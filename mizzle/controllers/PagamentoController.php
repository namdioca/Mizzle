<?php
class PagamentoController extends Controller
{
    private const METODOS = ['credito' => 'cartao credito', 'debito' => 'cartao debito', 'boleto' => 'boleto', 'pix' => 'pix'];

    public function index(): void
    {
        $this->exigirLogin();
        $usuario = usuarioLogado();
        $idUsuario = (int) $usuario['id_usuarios'];

        $carrinho = new Carrinho();
        $itens = $carrinho->itens($idUsuario);
        if (!$itens) {
            redirecionar('carrinho');
        }

        $enderecoModelo = new Endereco();
        $endereco = $enderecoModelo->buscarPorUsuario($idUsuario);
        $metodo = 'credito';
        $erro = null;
        $d = ['nome' => '', 'email' => $usuario['email'], 'telefone' => '', 'cpf' => ''];

        if ($this->ehPost()) {
            $metodo = array_key_exists($_POST['metodo'] ?? '', self::METODOS) ? $_POST['metodo'] : 'credito';
            foreach (['nome', 'email', 'telefone', 'cpf'] as $campo) {
                $d[$campo] = trim($_POST[$campo] ?? '');
            }
            [$endereco, $erroEndereco] = Endereco::lerPost();

            if ($d['nome'] === '' || $d['email'] === '') {
                $erro = 'Preencha nome e e-mail para continuar.';
            } elseif (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
                $erro = 'Informe um e-mail válido.';
            } elseif ($d['cpf'] !== '' && !self::cpfValido($d['cpf'])) {
                $erro = 'CPF inválido.';
            } elseif ($erroEndereco !== null) {
                $erro = $erroEndereco;
            } elseif (($erroPagamento = self::validarPagamento($metodo)) !== null) {
                $erro = $erroPagamento;
            } else {
                // Dados de cartão são só validados (simulação) - nunca são gravados.
                $enderecoModelo->salvar($idUsuario, $endereco);
                $idPedido = (new Pedido())->fechar($idUsuario, $itens, self::METODOS[$metodo]);
                $carrinho->esvaziar($idUsuario);
                redirecionar('confirmacao', ['id' => $idPedido]);
            }
        }

        $this->view('pagamento/index', [
            'itens' => $itens, 'total' => Carrinho::total($itens),
            'endereco' => $endereco, 'metodo' => $metodo, 'erro' => $erro, 'd' => $d,
        ], ['titulo' => 'Pagamento — Mizzle']);
    }

    public function confirmacao(): void
    {
        $this->exigirLogin();
        $pedido = (new Pedido())->buscarDoUsuario((int) ($_GET['id'] ?? 0), (int) usuarioLogado()['id_usuarios']);
        if (!$pedido) {
            $this->naoEncontrado('Pedido não encontrado.');
        }
        $this->view('pagamento/confirmacao', ['pedido' => $pedido], ['titulo' => 'Pedido realizado — Mizzle']);
    }

    private static function validarPagamento(string $metodo): ?string
    {
        if ($metodo === 'boleto' || $metodo === 'pix') {
            return null;
        }
        $numero = preg_replace('/\D/', '', $_POST['numero_cartao'] ?? '');
        $nome = trim($_POST['nome_cartao'] ?? '');
        $validade = trim($_POST['validade'] ?? '');
        $cvv = preg_replace('/\D/', '', $_POST['cvv'] ?? '');

        if (strlen($numero) < 13 || strlen($numero) > 19 || !self::luhn($numero)) {
            return 'Número do cartão inválido.';
        }
        if ($nome === '') {
            return 'Informe o nome impresso no cartão.';
        }
        if (!preg_match('/^(0[1-9]|1[0-2])\/(\d{2}|\d{4})$/', $validade)) {
            return 'Validade inválida. Use o formato MM/AA.';
        }
        [$mes, $ano] = explode('/', $validade);
        $ano = strlen($ano) === 2 ? 2000 + (int) $ano : (int) $ano;
        if (mktime(0, 0, 0, (int) $mes + 1, 1, $ano) <= time()) {
            return 'Cartão vencido.';
        }
        if (strlen($cvv) < 3 || strlen($cvv) > 4) {
            return 'CVV inválido.';
        }
        return null;
    }

    private static function luhn(string $numero): bool
    {
        $soma = 0;
        $dobra = false;
        for ($i = strlen($numero) - 1; $i >= 0; $i--) {
            $n = (int) $numero[$i];
            if ($dobra && ($n *= 2) > 9) {
                $n -= 9;
            }
            $soma += $n;
            $dobra = !$dobra;
        }
        return $soma % 10 === 0;
    }

    private static function cpfValido(string $cpf): bool
    {
        $cpf = preg_replace('/\D/', '', $cpf);
        if (strlen($cpf) !== 11 || preg_match('/^(\d)\1{10}$/', $cpf)) {
            return false;
        }
        for ($t = 9; $t < 11; $t++) {
            $soma = 0;
            for ($i = 0; $i < $t; $i++) {
                $soma += (int) $cpf[$i] * (($t + 1) - $i);
            }
            if ((int) $cpf[$t] !== ((10 * $soma) % 11) % 10) {
                return false;
            }
        }
        return true;
    }
}
