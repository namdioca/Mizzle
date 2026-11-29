Mizzle

Loja de jogos online para crianças de 0 a 12 anos, com conta criada pelo responsável (18+), 
carrinho, pagamento simulado, biblioteca de jogos e painel administrativo.

**Site no ar:** [https://mizzle.lovestoblog.com/]

Funcionalidades

- Catálogo de jogos por **faixa etária** (0–5, 6–8, 9–12) e por **categoria** (maquiagem, ação, cozinha, aventura, educativo, quebra-cabeça)
- Cadastro e login (somente maiores de 18 anos) com senha criptografada
- Carrinho de compras e pagamento simulado (cartão de crédito/débito, boleto e Pix)
- **Minha Biblioteca** com os jogos comprados
- Perfil do usuário: editar dados, trocar senha, foto de perfil e endereço
- Preenchimento automático de endereço pelo CEP (API **ViaCEP**)
- Central de suporte com chamados e respostas
- Painel de administração: jogos, usuários, pedidos e suporte

Tecnologias

- **PHP 8** (sem framework, arquitetura MVC própria: `controllers/`, `models/`, `views/`, `core/`)
- **MySQL / MariaDB** com PDO
- HTML, CSS e JavaScript
- API externa: ViaCEP

Segurança implementada

- Consultas SQL com *prepared statements* (PDO)
- Proteção contra CSRF em todos os formulários
- Senhas com `password_hash`
- Validação do tipo real das imagens enviadas e bloqueio de execução de PHP em `uploads/`
- Conferência de dono em pedidos, chamados e biblioteca
- Contas banidas são desconectadas na hora

Como rodar no seu computador

1. Instale o [XAMPP](https://www.apachefriends.org/) e inicie **Apache** e **MySQL**.
2. Copie o projeto para `C:\xampp\htdocs\mizzle`.
3. Abra o phpMyAdmin (`http://localhost/phpmyadmin`), crie um banco chamado `mizzle` e **importe** o arquivo `database/mizzle.sql`.
4. (Opcional) Se o seu MySQL tiver usuário/senha diferentes do padrão, copie `config/db.local.example.php` para `config/db.local.php` e preencha os dados.
5. Acesse `http://localhost/mizzle`.

Estrutura

```
config/        configurações e rotas
controllers/   lógica de cada página
core/          roteador, banco de dados e funções auxiliares
models/        acesso ao banco
views/         telas (HTML + PHP)
services/      integração com a API ViaCEP
public/        CSS, JavaScript, imagens e uploads
database/      script SQL do banco
```

Observações

- O pagamento é **apenas uma simulação**: nenhum dado de cartão é guardado e nenhuma cobrança real é feita.
- Projeto criado para fins educacionais.

Autores

- [Luísa Gomes]
- [Yasmin Félix]
