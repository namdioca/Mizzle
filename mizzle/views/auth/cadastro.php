<form class="form-card" method="post" action="<?= url('cadastro') ?>">
  <?= csrfField() ?>
  <div class="form-card-header">Criar conta na Mizzle</div>
  <div class="form-card-body">
    <?php if ($erro): ?><div class="flash flash-erro" role="alert"><?= esc($erro) ?></div><?php endif; ?>
    <div class="field">
      <label for="usuario">Nome de usuário</label>
      <input id="usuario" name="usuario" value="<?= esc($d['usuario']) ?>" required maxlength="50" autocomplete="username">
    </div>
    <div class="field">
      <label for="email">E-mail</label>
      <input id="email" name="email" type="email" value="<?= esc($d['email']) ?>" required maxlength="100" autocomplete="email">
    </div>
    <div class="field-row">
      <div class="field">
        <label for="senha">Senha</label>
        <input id="senha" name="senha" type="password" required minlength="8" autocomplete="new-password">
      </div>
      <div class="field">
        <label for="confirmarSenha">Confirmar senha</label>
        <input id="confirmarSenha" name="confirmarSenha" type="password" required minlength="8" autocomplete="new-password">
      </div>
    </div>
    <div class="field">
      <label for="nascimento">Data de nascimento (do responsável)</label>
      <input id="nascimento" name="nascimento" type="date" value="<?= esc($d['nascimento']) ?>" required max="<?= date('Y-m-d') ?>">
    </div>
    <div class="checkbox-row">
      <input id="termos" name="termos" type="checkbox" value="1" required>
      <label for="termos">Li e aceito os termos de uso da Mizzle</label>
    </div>
    <button class="btn-primary" type="submit">Criar conta</button>
    <p class="form-note">Já tem conta? <a class="link-muted" href="<?= url('login') ?>">Entrar</a></p>
  </div>
  <div class="form-card-footer"></div>
</form>
