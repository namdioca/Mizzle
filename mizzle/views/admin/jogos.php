<?php
require __DIR__ . '/_topo.php';
// Valores do formulário: jogo em edição, ou o que foi digitado antes de um erro de validação.
$v = [
  'id' => $editando['id_jogos'] ?? ($antigo['id'] ?? ''),
  'nome' => $editando['titulo'] ?? ($antigo['nome'] ?? ''),
  'categoria' => $editando['categoria'] ?? ($antigo['categoria'] ?? ''),
  'descricao' => $editando['descricao'] ?? ($antigo['descricao'] ?? ''),
  'faixa' => $editando['faixa'] ?? ($antigo['faixa'] ?? ''),
  'desenvolvedor' => $editando['desenvolvedor'] ?? ($antigo['desenvolvedor'] ?? ''),
  'preco' => $editando['preco'] ?? ($antigo['preco'] ?? ''),
  'destaque' => $editando ? $editando['destaque'] : !empty($antigo['destaque']),
];
$emEdicao = (bool) $editando || !empty($antigo['id']);
?>
<h1 class="admin-title"><?= $emEdicao ? 'Editar jogo' : 'Adicionar jogo' ?></h1>

<form method="post" action="<?= url('admin_salvar') ?>" enctype="multipart/form-data">
  <?= csrfField() ?>
  <input type="hidden" name="id" value="<?= esc($v['id']) ?>">
  <div class="admin-grid">
    <div class="upload-col">
      <label class="upload-box" id="upload-preview" for="upload-input">
        <?php if ($editando && capaUrl($editando['imagem'])): ?>
          <img src="<?= esc($editando['imagem']) ?>" alt="Capa atual">
        <?php else: ?>
          <span class="plus">+</span><span>Upload do jogo</span>
        <?php endif; ?>
      </label>
      <input id="upload-input" name="capa" type="file" accept="image/jpeg,image/png,image/gif,image/webp" style="display:none" data-preview="upload-preview">
    </div>

    <div class="field">
      <label for="nome">Nome do jogo</label>
      <input id="nome" name="nome" value="<?= esc($v['nome']) ?>" required maxlength="100">
    </div>
    <div class="field">
      <label for="categoria">Categoria</label>
      <select id="categoria" name="categoria" required>
        <option value="">Selecione</option>
        <?php foreach (CATEGORIAS as $slug => $c): ?>
          <option value="<?= $slug ?>" <?= $v['categoria'] === $slug ? 'selected' : '' ?>><?= esc($c['nome']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field">
      <label for="descricao">Descrição</label>
      <textarea id="descricao" name="descricao" required maxlength="500"><?= esc($v['descricao']) ?></textarea>
    </div>
    <div class="field">
      <label for="faixa">Faixa etária</label>
      <select id="faixa" name="faixa" required>
        <option value="">Selecione</option>
        <?php foreach (FAIXAS as $valor => $f): ?>
          <option value="<?= $valor ?>" <?= $v['faixa'] === $valor ? 'selected' : '' ?>><?= esc($f['rotulo']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field">
      <label for="desenvolvedor">Desenvolvedor</label>
      <input id="desenvolvedor" name="desenvolvedor" value="<?= esc($v['desenvolvedor']) ?>" required maxlength="50">
    </div>
    <div class="field">
      <label for="preco">Preço (R$)</label>
      <input id="preco" name="preco" type="number" min="0" step="0.10" value="<?= esc($v['preco']) ?>" required>
    </div>
    <div class="checkbox-row" style="grid-column: 2">
      <input id="destaque" name="destaque" type="checkbox" value="1" <?= $v['destaque'] ? 'checked' : '' ?>>
      <label for="destaque">Mostrar em "Jogos em destaque"</label>
    </div>
  </div>

  <hr class="divider">
  <div style="display:flex;gap:14px;justify-content:flex-end;">
    <?php if ($emEdicao): ?><a class="btn-danger btn-link" href="<?= url('admin') ?>" style="width:auto;padding:13px 28px;">Cancelar</a><?php endif; ?>
    <button type="submit" class="btn-publish" style="float:none"><?= $emEdicao ? 'Salvar alterações' : 'Publicar' ?></button>
  </div>
</form>

<div class="admin-list">
  <?php if (!$jogos): ?><div class="empty-state">Nenhum jogo cadastrado ainda.</div><?php endif; ?>
  <?php foreach ($jogos as $g): ?>
    <div class="admin-list-item" <?= $g['ativo'] ? '' : 'style="opacity:.55"' ?>>
      <div class="game-cover" style="background:<?= esc($g['cor']) ?>"><?= capaHtml($g) ?></div>
      <div class="grow">
        <strong><?= esc($g['titulo']) ?> <?= $g['destaque'] ? '⭐' : '' ?> <?= $g['ativo'] ? '' : '(oculto)' ?></strong>
        <small><?= esc(categoriaLabel($g['categoria'])) ?> · <?= esc(faixaLabel($g['faixa'])) ?> · <?= precoLabel($g['preco']) ?> · <?= esc($g['desenvolvedor']) ?></small>
      </div>
      <a class="edit-btn" href="<?= url('admin', ['editar' => $g['id_jogos']]) ?>">Editar</a>
      <form method="post" action="<?= url('admin_remover') ?>" class="form-inline" data-confirmar="Excluir este jogo do catálogo?">
        <?= csrfField() ?>
        <input type="hidden" name="id" value="<?= (int) $g['id_jogos'] ?>">
        <button class="del-btn" type="submit">Excluir</button>
      </form>
    </div>
  <?php endforeach; ?>
</div>
<?php require __DIR__ . '/_base.php'; ?>
