<!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="UTF-8"><title>Erro — Mizzle</title>
<link rel="stylesheet" href="public/css/style.css"></head>
<body><main><div class="confirm-card"><h1>Algo deu errado 😕</h1>
<p>Não foi possível concluir o que você pediu. Tente de novo em instantes.</p>
<?php if (!empty($detalhe)): ?><pre style="text-align:left;white-space:pre-wrap"><?= htmlspecialchars($detalhe) ?></pre><?php endif; ?>
<a class="btn-primary btn-link" href="index.php">Voltar ao início</a></div></main></body></html>
