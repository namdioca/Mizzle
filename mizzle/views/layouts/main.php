<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($titulo) ?></title>
  <meta name="description" content="<?= esc($descricao) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Merriweather+Sans:ital,wght@0,400;0,700;0,800;1,400;1,700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="public/css/style.css">
  <link rel="stylesheet" href="public/css/extra.css">
</head>
<body>
  <?php require BASE_PATH . '/views/layouts/header.php'; ?>

  <main class="<?= esc($classeMain) ?>">
    <?php if ($flashOk): ?><div class="flash flash-ok" role="status"><?= esc($flashOk) ?></div><?php endif; ?>
    <?php if ($flashErro): ?><div class="flash flash-erro" role="alert"><?= esc($flashErro) ?></div><?php endif; ?>
    <?= $conteudo ?>
  </main>

  <footer class="site-footer">
    <p>© <?= date('Y') ?> Mizzle — jogos divertidos e seguros para crianças. ·
      <a href="<?= url('suporte') ?>">Fale com o suporte</a>
      <?php if (ehAdmin()): ?> · <a href="<?= url('admin') ?>">Área administrativa</a><?php endif; ?></p>
  </footer>

  <script src="public/js/app.js" defer></script>
</body>
</html>
