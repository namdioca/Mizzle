<div class="library-header">
  <h1>Minha Biblioteca de Jogos</h1>
  <p>Aqui estão todos os seus jogos adquiridos no Mizzle. Divirta-se quando quiser!</p>
</div>

<div class="library-grid">
  <?php if (!$jogos): ?>
    <div class="empty-library empty-state" style="grid-column:1/-1">
      <h2>Sua biblioteca está vazia</h2>
      <p>Você ainda não adquiriu nenhum jogo. Explore nosso catálogo e encontre diversão para todas as idades!</p>
      <a href="<?= url('catalogo') ?>" class="btn-primary btn-link" style="max-width:280px;margin:0 auto">Ver Jogos Disponíveis</a>
    </div>
  <?php endif; ?>

  <?php foreach ($jogos as $j): ?>
    <div class="library-card">
      <div class="library-card-media" style="background:<?= esc($j['cor']) ?>">
        <?php if (capaUrl($j['imagem'])): ?><?= capaHtml($j) ?><?php else: ?><span class="game-emoji"><?= esc($j['emoji'] ?: '🎮') ?></span><?php endif; ?>
      </div>
      <div class="library-card-body">
        <h3><?= esc($j['titulo']) ?></h3>
        <span class="badge-age">Faixa: <?= esc(faixaLabel($j['faixa'])) ?></span>
        <a class="btn-play" href="<?= url('jogar', ['id' => $j['id_jogos']]) ?>">▶ Jogar Agora</a>
      </div>
    </div>
  <?php endforeach; ?>
</div>
