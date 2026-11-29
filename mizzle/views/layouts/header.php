<?php $u = usuarioLogado(); ?>
<header class="site-header">
  <div class="header-top">
    <a class="logo" href="<?= url('home') ?>" aria-label="Início">
      <img src="public/img/logomizzle.png" alt="Logo Mizzle" style="height: 130px;">
    </a>
    <a class="btn-support" href="<?= url('suporte') ?>">SUPORTE</a>

    <form class="search-form" role="search" action="index.php" method="get">
      <input type="hidden" name="page" value="catalogo">
      <input type="search" name="q" placeholder="Pesquisar..." aria-label="Pesquisar jogos" value="<?= esc($_GET['q'] ?? '') ?>" maxlength="60">
      <button type="submit" aria-label="Buscar">
        <img src="public/img/lupa.png" alt="Buscar" style="width: 18px; height: 18px; vertical-align: middle;">
      </button>
    </form>

    <div class="header-actions">
      <a class="icon-btn" href="<?= url('carrinho') ?>" title="Carrinho">
        <img src="public/img/carrinho-de-compras.png" alt="Carrinho" style="width: 24px; height: 24px; vertical-align: middle;">
        <span class="cart-badge"><?= (int) $carrinhoQtd ?></span>
      </a>
      <a class="icon-btn" style="padding: 0; overflow: hidden;" href="<?= url($u ? 'conta' : 'login') ?>" title="<?= $u ? 'Minha conta' : 'Entrar' ?>">
        <?php if ($u && capaUrl($u['foto_perfil'] ?? null)): ?>
          <img src="<?= esc($u['foto_perfil']) ?>" alt="Perfil" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover; display: block;">
        <?php else: ?>
          <img src="public/img/pessoa.png" alt="Perfil" style="width: 24px; height: 24px; vertical-align: middle;">
        <?php endif; ?>
      </a>
    </div>
  </div>

  <?php if ($navIdade): ?>
    <nav class="sub-nav">
      <div class="nav-links-left">
        <?php foreach (FAIXAS as $valor => $f): ?>
          <a href="<?= url('catalogo', ['faixa' => $valor]) ?>" class="<?= $faixaAtiva === $valor ? 'active' : '' ?>"><?= esc($f['menu']) ?></a>
        <?php endforeach; ?>
      </div>
      <div class="nav-links-right">
        <a href="<?= url('biblioteca') ?>" class="nav-library-link">Minha Biblioteca</a>
      </div>
    </nav>
  <?php endif; ?>
</header>
