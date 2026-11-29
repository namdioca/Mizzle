<?php require __DIR__ . '/_topo.php'; ?>
<h1 class="admin-title">Usuários</h1>
<div class="tabela-rolavel">
<table class="tabela">
  <thead><tr><th>Usuário</th><th>E-mail</th><th>Cadastro</th><th>Jogos</th><th>Status</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($usuarios as $u): ?>
    <tr>
      <td><strong><?= esc($u['nome_usuario']) ?></strong> <?= $u['is_admin'] ? '<span class="status-pill status-resolvido">admin</span>' : '' ?></td>
      <td><?= esc($u['email']) ?></td>
      <td><?= formatarData($u['criado_em']) ?></td>
      <td><?= (int) $u['jogos'] ?></td>
      <td><span class="status-pill status-<?= $u['status'] === 'ativo' ? 'resolvido' : ($u['status'] === 'banido' ? 'fechado' : 'pendente') ?>"><?= esc($u['status']) ?></span></td>
      <td>
        <?php if (!$u['is_admin']): ?>
          <form method="post" action="<?= url('admin_usuario_status') ?>" class="form-inline">
            <?= csrfField() ?>
            <input type="hidden" name="id" value="<?= (int) $u['id_usuarios'] ?>">
            <select name="status" aria-label="Novo status">
              <?php foreach (['ativo', 'inativo', 'banido'] as $s): ?><option <?= $s === $u['status'] ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
            </select>
            <button class="btn-mini" type="submit">Salvar</button>
          </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php require __DIR__ . '/_base.php'; ?>
