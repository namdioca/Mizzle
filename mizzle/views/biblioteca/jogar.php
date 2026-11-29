<div class="confirm-card">
  <div class="confirm-check" style="background:<?= esc($jogo['cor']) ?>;color:#040716"><?= capaUrl($jogo['imagem']) ? '🎮' : esc($jogo['emoji'] ?: '🎮') ?></div>
  <h1>Iniciando <?= esc($jogo['titulo']) ?>!</h1>
  <p>Divirta-se!</p>
  <a class="btn-primary btn-link" style="margin-top:16px" href="<?= url('biblioteca') ?>">Voltar para a biblioteca</a>
</div>
