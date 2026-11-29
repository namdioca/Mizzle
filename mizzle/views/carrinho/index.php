<h1 class="page-title">Seu carrinho</h1>
<div class="cart-layout">
  <div id="cart-items">
    <?php if (!$itens): ?>
      <div class="empty-state">Seu carrinho está vazio. <a class="link-muted" href="<?= url('home') ?>">Ver jogos</a></div>
    <?php endif; ?>

    <?php foreach ($itens as $i): ?>
      <div class="cart-item">
        <div class="game-cover" style="background:<?= esc($i['cor']) ?>"><?= capaHtml($i) ?></div>
        <div class="cart-item-info">
          <div class="game-name"><?= esc($i['titulo']) ?></div>
          <div class="game-meta"><?= esc(categoriaLabel($i['categoria'])) ?> · <?= esc(faixaLabel($i['faixa'])) ?></div>
          <div class="game-meta">
            Qtd:
            <form method="post" action="<?= url('carrinho_quantidade') ?>" class="form-inline">
              <?= csrfField() ?>
              <input type="hidden" name="jogo_id" value="<?= (int) $i['id_jogos'] ?>">
              <button class="btn-mini" style="padding:2px 9px" type="submit" name="qtd" value="<?= (int) $i['quantidade'] - 1 ?>" aria-label="Diminuir">−</button>
              <strong style="margin:0 6px"><?= (int) $i['quantidade'] ?></strong>
              <button class="btn-mini" style="padding:2px 9px" type="submit" name="qtd" value="<?= (int) $i['quantidade'] + 1 ?>" aria-label="Aumentar">+</button>
            </form>
          </div>
        </div>
        <div class="cart-item-price"><?= precoLabel($i['subtotal']) ?></div>
        <form method="post" action="<?= url('carrinho_remover') ?>" class="form-inline">
          <?= csrfField() ?>
          <input type="hidden" name="jogo_id" value="<?= (int) $i['id_jogos'] ?>">
          <button class="remove-btn" type="submit" title="Remover" aria-label="Remover <?= esc($i['titulo']) ?>">✕</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>

  <aside class="summary-card">
    <div class="summary-header">Resumo do pedido</div>
    <div class="summary-body">
      <?php foreach ($itens as $i): ?>
        <div class="summary-row"><span><?= esc($i['titulo']) ?> × <?= (int) $i['quantidade'] ?></span><span><?= precoLabel($i['subtotal']) ?></span></div>
      <?php endforeach; ?>
      <div class="summary-row total"><span>Total</span><span><?= precoLabel($total) ?></span></div>
    </div>
    <div style="padding: 0 20px 20px;">
      <?php if ($itens): ?>
        <a class="btn-primary btn-link" href="<?= url('pagamento') ?>">Continuar para pagamento</a>
      <?php else: ?>
        <button class="btn-primary" type="button" disabled>Continuar para pagamento</button>
      <?php endif; ?>
    </div>
  </aside>
</div>
