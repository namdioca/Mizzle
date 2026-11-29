<?php if (estaLogado()): ?>
<form class="form-card" method="post" action="<?= url('suporte_criar') ?>">
  <?= csrfField() ?>
  <div class="form-card-header">Fale com o suporte</div>
  <div class="form-card-body">
    <div class="field">
      <label for="assunto">Assunto</label>
      <input id="assunto" name="assunto" value="<?= esc($antigo['assunto']) ?>" required maxlength="150">
    </div>
    <div class="field">
      <label for="categoria">Categoria</label>
      <select id="categoria" name="categoria" required>
        <option value="">Selecione</option>
        <?php foreach ($categorias as $c): ?>
          <option value="<?= esc($c) ?>" <?= $antigo['categoria'] === $c ? 'selected' : '' ?>><?= esc($c) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field">
      <label for="descricao">Descrição</label>
      <textarea id="descricao" name="descricao" required maxlength="5000"><?= esc($antigo['descricao']) ?></textarea>
    </div>
    <button class="btn-primary" type="submit">Enviar</button>
  </div>
  <div class="form-card-footer"></div>
</form>

<?php if ($chamados): ?>
  <div class="form-card" style="margin-top:24px">
    <div class="form-card-header">Meus chamados</div>
    <div class="form-card-body">
      <?php foreach ($chamados as $c): ?>
        <a class="chamado-item" href="<?= url('suporte_chamado', ['id' => $c['id_suporte']]) ?>">
          <span><strong>#<?= (int) $c['id_suporte'] ?> · <?= esc($c['assunto']) ?></strong><br><small><?= esc($c['categoria']) ?> · <?= date('d/m/Y H:i', strtotime($c['data_abertura'])) ?></small></span>
          <span class="status-pill status-<?= strtolower($c['status']) ?>"><?= esc($c['status']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
<?php endif; ?>

<?php else: ?>
<div class="form-card">
  <div class="form-card-header">Fale com o suporte</div>
  <div class="form-card-body">
    <p>Para abrir um chamado, entre na sua conta. Assim a equipe da Mizzle consegue ajudar você com o seu pedido, pagamento ou jogo.</p>
    <a class="btn-primary btn-link" href="<?= url('login') ?>">Entrar</a>
    <p class="form-note">Ainda não tem conta? <a class="link-muted" href="<?= url('cadastro') ?>">Criar conta</a></p>
  </div>
  <div class="form-card-footer"></div>
</div>
<?php endif; ?>
