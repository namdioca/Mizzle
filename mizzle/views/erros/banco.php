<!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="UTF-8"><title>Banco de dados — Mizzle</title>
<link rel="stylesheet" href="public/css/style.css"></head>
<body><main><div class="confirm-card" style="max-width:640px;text-align:left">
<h1>Não foi possível conectar ao banco de dados</h1>
<p>Confira se o MySQL/MariaDB está ligado e se os dados em <code>config/config.php</code> estão certos (host, usuário, senha, nome do banco).</p>
<p>Se esta é a primeira execução, instale o banco rodando no terminal, dentro da pasta do projeto:</p>
<pre style="background:#f3f3f3;padding:10px;border-radius:5px">php database/instalar.php</pre>
<p>ou abra <code>database/instalar.php</code> no navegador.</p>
<?php if (getenv('MIZZLE_DEBUG')): ?><pre style="white-space:pre-wrap"><?= htmlspecialchars($mensagemTecnica ?? '') ?></pre><?php endif; ?>
</div></main></body></html>
