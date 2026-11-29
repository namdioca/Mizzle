<div class="account-card-custom">
  <div class="card-purple-header">
    <img src="public/img/logomizzle.png" alt="Logo Mizzle" class="card-logo">
  </div>

  <div class="card-white-body">
    <div class="perfil-resumo">
      <?php if (capaUrl($usuario['foto_perfil'])): ?>
        <img class="header-avatar-img perfil-foto" src="<?= esc($usuario['foto_perfil']) ?>" alt="Foto de perfil">
      <?php endif; ?>
      <div>
        <strong><?= esc($usuario['nome_usuario']) ?></strong><br>
        <small><?= esc($usuario['email']) ?> · nascimento <?= formatarData($usuario['data_nascimento']) ?></small>
        <?php if ($endereco): ?>
          <br><small>📍 <?= esc($endereco['rua']) ?>, <?= (int) $endereco['numero'] ?> — <?= esc($endereco['cidade']) ?>/<?= esc($endereco['estado']) ?></small>
        <?php endif; ?>
      </div>
    </div>

    <div class="buttons-container">
      <a class="btn-pink-edit" href="#modal-foto">Editar foto de perfil</a>
      <a class="btn-pink-edit" href="#modal-nome_usuario">Editar nome de usuário</a>
      <a class="btn-pink-edit" href="#modal-data_nascimento">Editar data de nascimento</a>
      <a class="btn-pink-edit" href="#modal-senha">Editar senha</a>
      <a class="btn-pink-edit" href="#modal-email">Editar email</a>
      <a class="btn-pink-edit" href="#modal-endereco"><?= $endereco ? 'Editar endereço' : 'Cadastrar endereço' ?></a>
      <?php if (ehAdmin()): ?><a class="btn-pink-edit" href="<?= url('admin') ?>">Painel administrativo</a><?php endif; ?>
      <form method="post" action="<?= url('logout') ?>" style="margin:0">
        <?= csrfField() ?>
        <button type="submit" class="btn-logout">Sair da conta</button>
      </form>
    </div>
  </div>
  <div class="card-purple-footer"></div>
</div>

<?php
/* Modais abrem por :target (sem JavaScript): o botão é um link para #modal-xxx e "Cancelar" volta para #. */
function modalSimples(string $campo, string $titulo, string $tipo, string $valorAtual, string $extra = ''): void { ?>
  <div id="modal-<?= $campo ?>" class="modal-overlay alvo">
    <form class="modal-content" method="post" action="<?= url('conta_atualizar') ?>">
      <?= csrfField() ?>
      <input type="hidden" name="campo" value="<?= $campo ?>">
      <h3 class="modal-titulo"><?= esc($titulo) ?></h3>
      <input type="<?= $tipo ?>" name="valor" value="<?= esc($valorAtual) ?>" required <?= $extra ?>>
      <div class="modal-actions">
        <button type="submit" class="btn-save">Confirmar</button>
        <a href="#" class="btn-cancel">Cancelar</a>
      </div>
    </form>
  </div>
<?php }
modalSimples('nome_usuario', 'Editar nome de usuário', 'text', $usuario['nome_usuario'], 'maxlength="50" autocomplete="username"');
modalSimples('email', 'Editar e-mail', 'email', $usuario['email'], 'maxlength="100" autocomplete="email"');
modalSimples('data_nascimento', 'Editar data de nascimento', 'date', $usuario['data_nascimento'], 'max="' . date('Y-m-d') . '"');
?>

<div id="modal-senha" class="modal-overlay alvo">
  <form class="modal-content" method="post" action="<?= url('conta_atualizar') ?>">
    <?= csrfField() ?>
    <input type="hidden" name="campo" value="senha">
    <h3 class="modal-titulo">Editar senha</h3>
    <input type="password" name="senha_atual" placeholder="Senha atual" required autocomplete="current-password">
    <input type="password" name="nova_senha" placeholder="Nova senha (mín. 8 caracteres)" required minlength="8" autocomplete="new-password">
    <input type="password" name="confirmar_senha" placeholder="Confirmar nova senha" required minlength="8" autocomplete="new-password">
    <div class="modal-actions">
      <button type="submit" class="btn-save">Confirmar</button>
      <a href="#" class="btn-cancel">Cancelar</a>
    </div>
  </form>
</div>

<div id="modal-foto" class="modal-overlay alvo">
  <form class="modal-content" method="post" action="<?= url('conta_foto') ?>" enctype="multipart/form-data">
    <?= csrfField() ?>
    <h3 class="modal-titulo">Editar foto de perfil</h3>
    <input type="file" name="foto" accept="image/jpeg,image/png,image/gif,image/webp" required style="margin: 20px 0; width: 100%;">
    <div class="modal-actions">
      <button type="submit" class="btn-save">Confirmar</button>
      <a href="#" class="btn-cancel">Cancelar</a>
    </div>
  </form>
</div>

<div id="modal-endereco" class="modal-overlay alvo">
  <form class="modal-content largo" method="post" action="<?= url('conta_endereco') ?>">
    <?= csrfField() ?>
    <h3 class="modal-titulo">Meu endereço</h3>
    <?php $end = $endereco; require BASE_PATH . '/views/partials/form_endereco.php'; ?>
    <div class="modal-actions" style="margin-top:16px">
      <button type="submit" class="btn-save">Salvar endereço</button>
      <a href="#" class="btn-cancel">Cancelar</a>
    </div>
  </form>
</div>
