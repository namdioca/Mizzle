<?php
/* Usado pelo usuário e pelo painel admin. Espera $chamado, $mensagens, $acaoResponder, $voltar e opcional $statusOpcoes (admin). */
$admin = isset($statusOpcoes);
?>
<div class="form-card" style="max-width:760px">
  <div class="form-card-header">Chamado #<?= (int) $chamado['id_suporte'] ?> · <?= esc($chamado['assunto']) ?></div>
  <div class="form-card-body">
    <p class="chamado-meta">
      <span class="status-pill status-<?= strtolower($chamado['status']) ?>"><?= esc($chamado['status']) ?></span>
      <?= esc($chamado['categoria']) ?> · aberto em <?= date('d/m/Y H:i', strtotime($chamado['data_abertura'])) ?>
      <?php if ($admin): ?> · por <strong><?= esc($chamado['nome_usuario']) ?></strong> (<?= esc($chamado['email']) ?>)<?php endif; ?>
    </p>

    <div class="mensagem mensagem-usuario"><div class="mensagem-autor"><?= $admin ? esc($chamado['nome_usuario']) : 'Você' ?></div><?= nl2br(esc($chamado['descricao'])) ?></div>
    <?php foreach ($mensagens as $m): ?>
      <div class="mensagem <?= $m['is_admin'] ? 'mensagem-equipe' : 'mensagem-usuario' ?>">
        <div class="mensagem-autor"><?= $m['is_admin'] ? 'Equipe Mizzle' : ($admin ? esc($m['nome_usuario']) : 'Você') ?> · <?= date('d/m/Y H:i', strtotime($m['data_envio'])) ?></div>
        <?= nl2br(esc($m['mensagem'])) ?>
      </div>
    <?php endforeach; ?>

    <?php if ($chamado['status'] !== 'Fechado' || $admin): ?>
      <form method="post" action="<?= url($acaoResponder) ?>" style="margin-top:20px">
        <?= csrfField() ?>
        <input type="hidden" name="id" value="<?= (int) $chamado['id_suporte'] ?>">
        <div class="field">
          <label for="mensagem"><?= $admin ? 'Responder ao usuário' : 'Responder' ?></label>
          <textarea id="mensagem" name="mensagem" maxlength="5000" <?= $admin ? '' : 'required' ?>></textarea>
        </div>
        <?php if ($admin): ?>
          <div class="field">
            <label for="status">Status do chamado</label>
            <select id="status" name="status">
              <?php foreach ($statusOpcoes as $s): ?>
                <option <?= $s === $chamado['status'] ? 'selected' : '' ?>><?= esc($s) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        <?php endif; ?>
        <button class="btn-primary" type="submit"><?= $admin ? 'Salvar' : 'Enviar resposta' ?></button>
      </form>
    <?php else: ?>
      <p class="form-note">Este chamado está fechado.</p>
    <?php endif; ?>
    <p class="form-note"><a class="link-muted" href="<?= url($voltar) ?>">← Voltar</a></p>
  </div>
  <div class="form-card-footer"></div>
</div>
