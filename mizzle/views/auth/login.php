<form class="form-card" method="post" action="<?= url('login') ?>">
  <?= csrfField() ?>
  <div class="form-card-header">Entrar na Mizzle</div>
  <div class="form-card-body">
    <?php if ($erro): ?><div class="flash flash-erro" role="alert"><?= esc($erro) ?></div><?php endif; ?>
    <div class="field">
      <label for="identificador">Nome de usuário ou e-mail</label>
      <input id="identificador" name="identificador" value="<?= esc($identificador) ?>" required autocomplete="username" maxlength="100">
    </div>
    <div class="field">
      <label for="senha">Senha</label>
      <input id="senha" name="senha" type="password" required autocomplete="current-password">
    </div>
    <div class="checkbox-row">
      <input id="lembrar" name="lembrar" type="checkbox" value="1">
      <label for="lembrar">Mantenha-me conectado</label>
    </div>
    <button class="btn-primary" type="submit">Entrar</button>
    <div class="form-links">
      <a class="link-muted" href="<?= url('suporte') ?>">Esqueci a senha</a>
      <a class="link-muted" href="<?= url('cadastro') ?>">Criar conta</a>
    </div>
  </div>
  <div class="form-card-footer"></div>
</form>
<p class="form-note">Ainda não tem conta? <a class="link-muted" href="<?= url('cadastro') ?>">Crie uma agora</a> para poder entrar.</p>
