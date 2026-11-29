<h1 class="page-title"><?= esc($tituloPagina) ?></h1>
<div style="position:relative">
  <?php if (!$total): ?>
    <div class="empty-state">Nenhum jogo encontrado por aqui. Que tal explorar outra categoria?</div>
  <?php else: ?>
    <?= confete(10) ?>
    <?php foreach ($grupos as $slug => $lista) {
        $id = 'cat-' . $slug; $tituloSecao = categoriaLabel($slug); $alt = true;
        require BASE_PATH . '/views/partials/secao_carrossel.php';
    } ?>
  <?php endif; ?>
</div>
