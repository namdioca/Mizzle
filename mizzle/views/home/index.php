<div id="home-sections" style="position:relative">
  <?= confete(16) ?>
  <?php
    $id = 'destaque'; $tituloSecao = 'Jogos em destaque'; $lista = $destaque; $alt = false;
    require BASE_PATH . '/views/partials/secao_carrossel.php';

    foreach ($grupos as $slug => $lista) {
        $id = $slug; $tituloSecao = tituloSecao($slug, categoriaLabel($slug)); $alt = false;
        require BASE_PATH . '/views/partials/secao_carrossel.php';
    }
  ?>
  <?php if (!$destaque && !$grupos): ?>
    <div class="empty-state">Ainda não há jogos no catálogo.</div>
  <?php endif; ?>
</div>
