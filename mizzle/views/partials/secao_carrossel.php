<?php /* Espera $id, $tituloSecao, $lista e opcional $alt. */ ?>
<?php if ($lista): ?>
<section class="section" id="<?= esc($id) ?>">
  <h2 class="section-title<?= !empty($alt) ? ' alt' : '' ?>"><?= esc($tituloSecao) ?></h2>
  <div class="carousel" data-carousel>
    <button class="carousel-arrow prev" type="button" aria-label="Anterior">‹</button>
    <div class="carousel-track">
      <?php foreach ($lista as $j) { require BASE_PATH . '/views/partials/cartao_jogo.php'; } ?>
    </div>
    <button class="carousel-arrow next" type="button" aria-label="Próximo">›</button>
  </div>
</section>
<?php endif; ?>
