<?php /* Espera $j (jogo). Cartão do catálogo: capa e nome levam ao jogo; o botão envia o formulário "adicionar ao carrinho". */ ?>
<article class="game-card">
  <a class="game-cover" href="<?= url('jogo', ['id' => $j['id_jogos']]) ?>" style="background:<?= esc($j['cor']) ?>" aria-label="<?= esc($j['titulo']) ?>"><?= capaHtml($j) ?></a>
  <div class="game-info">
    <a class="game-name" href="<?= url('jogo', ['id' => $j['id_jogos']]) ?>"><?= esc($j['titulo']) ?></a>
    <div class="game-meta"><?= esc(categoriaLabel($j['categoria'])) ?> · <?= esc(faixaLabel($j['faixa'])) ?></div>
    <div class="game-price-row">
      <span class="game-price"><?= precoLabel($j['preco']) ?></span>
      <form method="post" action="<?= url('carrinho_adicionar') ?>" class="form-inline">
        <?= csrfField() ?>
        <input type="hidden" name="jogo_id" value="<?= (int) $j['id_jogos'] ?>">
        <input type="hidden" name="voltar" value="<?= esc(urlAtual()) ?>">
        <button class="btn-mini" type="submit">+ Carrinho</button>
      </form>
    </div>
  </div>
  <div class="price-bar"></div>
</article>
