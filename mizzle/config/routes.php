<?php

return [
    // Vitrine
    'home'                => ['HomeController', 'index'],
    'catalogo'            => ['CatalogoController', 'index'],
    'jogo'                => ['JogoController', 'detalhe'],

    // Autenticação
    'login'               => ['AuthController', 'login', ['GET', 'POST']],
    'cadastro'            => ['AuthController', 'cadastro', ['GET', 'POST']],
    'logout'              => ['AuthController', 'logout', ['POST']],

    // Conta
    'conta'               => ['ContaController', 'index'],
    'conta_atualizar'     => ['ContaController', 'atualizar', ['POST']],
    'conta_foto'          => ['ContaController', 'foto', ['POST']],
    'conta_endereco'      => ['ContaController', 'endereco', ['POST']],

    // Carrinho, pagamento e biblioteca
    'carrinho'            => ['CarrinhoController', 'index'],
    'carrinho_adicionar'  => ['CarrinhoController', 'adicionar', ['POST']],
    'carrinho_quantidade' => ['CarrinhoController', 'quantidade', ['POST']],
    'carrinho_remover'    => ['CarrinhoController', 'remover', ['POST']],
    'pagamento'           => ['PagamentoController', 'index', ['GET', 'POST']],
    'confirmacao'         => ['PagamentoController', 'confirmacao'],
    'biblioteca'          => ['BibliotecaController', 'index'],
    'jogar'               => ['BibliotecaController', 'jogar'],

    // Suporte
    'suporte'             => ['SuporteController', 'index'],
    'suporte_criar'       => ['SuporteController', 'criar', ['POST']],
    'suporte_chamado'     => ['SuporteController', 'chamado'],
    'suporte_responder'   => ['SuporteController', 'responder', ['POST']],

    // API de endereço (JSON) - consulta o CEP no ViaCEP pelo servidor
    'api_cep'             => ['EnderecoController', 'cep'],

    // Administração
    'admin'               => ['AdminController', 'jogos'],
    'admin_salvar'        => ['AdminController', 'salvarJogo', ['POST']],
    'admin_remover'       => ['AdminController', 'removerJogo', ['POST']],
    'admin_usuarios'      => ['AdminController', 'usuarios'],
    'admin_usuario_status'=> ['AdminController', 'statusUsuario', ['POST']],
    'admin_pedidos'       => ['AdminController', 'pedidos'],
    'admin_pedido_pagar'  => ['AdminController', 'confirmarPedido', ['POST']],
    'admin_suporte'       => ['AdminController', 'suporte'],
    'admin_chamado'       => ['AdminController', 'chamado'],
    'admin_chamado_acao'  => ['AdminController', 'responderChamado', ['POST']],
];
