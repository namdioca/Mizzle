<?php require __DIR__ . '/_topo.php'; ?>
<h1 class="admin-title">Pedidos</h1>
<?php if (!$pedidos): ?><div class="empty-state">Nenhum pedido ainda.</div><?php else: ?>
<div class="tabela-rolavel">
<table class="tabela">
  <thead><tr><th>Nº</th><th>Cliente</th><th>Data</th><th>Total</th><th>Pagamento</th><th>Status</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($pedidos as $p): ?>
    <tr>
      <td>#<?= (int) $p['id_pedidos'] ?></td>
      <td><?= esc($p['nome_usuario']) ?><br><small><?= esc($p['email']) ?></small></td>
      <td><?= formatarData($p['data_pedido']) ?></td>
      <td><?= precoLabel($p['valor_total']) ?></td>
      <td><?= esc($p['metodo']) ?></td>
      <td><span class="status-pill status-<?= $p['status'] === 'pago' ? 'resolvido' : ($p['status'] === 'pendente' ? 'pendente' : 'fechado') ?>"><?= esc($p['status']) ?></span></td>
      <td>
        <?php if ($p['status'] === 'pendente'): ?>
          <form method="post" action="<?= url('admin_pedido_pagar') ?>" class="form-inline">
            <?= csrfField() ?>
            <input type="hidden" name="id" value="<?= (int) $p['id_pedidos'] ?>">
            <button class="btn-mini" type="submit">Confirmar pagamento</button>
          </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif; ?>
<?php require __DIR__ . '/_base.php'; ?>
