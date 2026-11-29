<div class="game-page-container">
  <p class="breadcrumb-custom">
    <a href="<?= url('home') ?>">Início</a> / <a href="<?= url('catalogo') ?>">Jogos</a> / <span><?= esc($jogo['titulo']) ?></span>
  </p>

  <div class="game-details-card">
    <div class="game-media-wrapper" style="background:<?= esc($jogo['cor']) ?>">
      <?php if (capaUrl($jogo['imagem'])): ?>
        <?= capaHtml($jogo) ?>
      <?php else: ?>
        <div style="font-size: 5rem;"><?= esc($jogo['emoji'] ?: '🎮') ?></div>
      <?php endif; ?>
    </div>
    <div class="game-info-wrapper">
      <div>
        <h1 class="game-title-custom"><?= esc($jogo['titulo']) ?></h1>
        <div class="game-tags">
          <span class="game-tag-badge"><?= esc(categoriaLabel($jogo['categoria'])) ?></span>
          <span class="game-tag-badge">Faixa: <?= esc(faixaLabel($jogo['faixa'])) ?></span>
          <span class="game-tag-badge"><?= esc($jogo['desenvolvedor']) ?></span>
        </div>
        <p class="game-description-text"><?= esc($jogo['descricao'] ?: 'Prepare-se para uma aventura incrível neste jogo do Mizzle! Desenvolvido para garantir a diversão e a imaginação das crianças.') ?></p>
      </div>

      <div class="game-price-action">
        <span class="game-price-value"><?= precoLabel($jogo['preco']) ?></span>
        <?php if ($possui): ?>
          <a class="btn-buy-game" href="<?= url('jogar', ['id' => $jogo['id_jogos']]) ?>">▶ Você já tem — jogar agora</a>
        <?php else: ?>
          <form method="post" action="<?= url('carrinho_adicionar') ?>" class="form-inline acoes-jogo">
            <?= csrfField() ?>
            <input type="hidden" name="jogo_id" value="<?= (int) $jogo['id_jogos'] ?>">
            <input type="hidden" name="voltar" value="<?= esc(urlAtual()) ?>">
            <button class="btn-buy-game" type="submit">+ Adicionar ao Carrinho</button>
            <button class="btn-buy-game btn-comprar-agora" type="submit" name="comprar_agora" value="1">Comprar agora</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
