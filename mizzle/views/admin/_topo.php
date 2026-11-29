<?php /* Abre o cartão do painel e mostra as abas. Espera $aba. */ ?>
<div class="admin-shell">
  <div class="admin-card">
    <div class="admin-card-header" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
      <span>Painel administrativo — Mizzle</span>
      <a class="admin-sair" href="<?= url('home') ?>">← Voltar à loja</a>
    </div>
    <nav class="admin-abas" aria-label="Seções do painel">
      <?php foreach (['jogos' => ['admin', 'Jogos'], 'usuarios' => ['admin_usuarios', 'Usuários'], 'pedidos' => ['admin_pedidos', 'Pedidos'], 'suporte' => ['admin_suporte', 'Suporte']] as $chave => [$rota, $rotulo]): ?>
        <a href="<?= url($rota) ?>" class="<?= $aba === $chave ? 'ativa' : '' ?>"><?= $rotulo ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="admin-card-body">
