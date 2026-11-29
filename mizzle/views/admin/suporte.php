<?php require __DIR__ . '/_topo.php'; ?>
<h1 class="admin-title">Chamados de suporte</h1>
<?php if (!$chamados): ?><div class="empty-state">Nenhum chamado aberto.</div><?php endif; ?>
<?php foreach ($chamados as $c): ?>
  <a class="chamado-item" href="<?= url('admin_chamado', ['id' => $c['id_suporte']]) ?>">
    <span><strong>#<?= (int) $c['id_suporte'] ?> · <?= esc($c['assunto']) ?></strong><br>
      <small><?= esc($c['nome_usuario']) ?> · <?= esc($c['categoria']) ?> · <?= date('d/m/Y H:i', strtotime($c['data_abertura'])) ?></small></span>
    <span class="status-pill status-<?= strtolower($c['status']) ?>"><?= esc($c['status']) ?></span>
  </a>
<?php endforeach; ?>
<?php require __DIR__ . '/_base.php'; ?>
