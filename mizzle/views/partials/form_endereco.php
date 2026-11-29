<?php
/* Campos de endereço (tabela enderecos). Espera $end (array). O CEP preenche o restante pela API de endereço (ViaCEP). */
$end = $end ?? [];
?>
<div class="bloco-endereco">
  <div class="field-row">
    <div class="field" style="max-width:190px">
      <label for="end_cep">CEP *</label>
      <input id="end_cep" name="end_cep" value="<?= esc($end['cep'] ?? '') ?>" inputmode="numeric" maxlength="9" placeholder="00000-000" autocomplete="postal-code" required>
    </div>
    <div class="field">
      <label for="end_rua">Rua *</label>
      <input id="end_rua" name="end_rua" value="<?= esc($end['rua'] ?? '') ?>" maxlength="100" autocomplete="address-line1" required>
    </div>
    <div class="field" style="max-width:110px">
      <label for="end_numero">Número *</label>
      <input id="end_numero" name="end_numero" value="<?= esc($end['numero'] ?? '') ?>" inputmode="numeric" maxlength="10" required>
    </div>
  </div>
  <div class="field-row">
    <div class="field">
      <label for="end_complemento">Complemento</label>
      <input id="end_complemento" name="end_complemento" value="<?= esc($end['complemento'] ?? '') ?>" maxlength="55" placeholder="Apto, bloco, casa...">
    </div>
    <div class="field">
      <label for="end_bairro">Bairro</label>
      <input id="end_bairro" name="end_bairro" value="<?= esc($end['bairro'] ?? '') ?>" maxlength="80">
    </div>
  </div>
  <div class="field-row">
    <div class="field">
      <label for="end_cidade">Cidade *</label>
      <input id="end_cidade" name="end_cidade" value="<?= esc($end['cidade'] ?? '') ?>" maxlength="50" autocomplete="address-level2" required>
    </div>
    <div class="field" style="max-width:110px">
      <label for="end_estado">Estado *</label>
      <select id="end_estado" name="end_estado" required>
        <option value="">UF</option>
        <?php foreach (UFS_BRASIL as $uf): ?>
          <option value="<?= $uf ?>" <?= (($end['estado'] ?? '') === $uf) ? 'selected' : '' ?>><?= $uf ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
  <small id="end-cep-status" class="cep-status" aria-live="polite">Digite o CEP para preencher rua, bairro, cidade e estado automaticamente.</small>
</div>
