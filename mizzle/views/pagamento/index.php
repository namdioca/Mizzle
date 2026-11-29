<div class="cart-layout">
  <form class="form-card" style="margin:0;" method="post" action="<?= url('pagamento') ?>" novalidate>
    <?= csrfField() ?>
    <div class="form-card-header">💳 Pagamento</div>
    <div class="form-card-body">
      <?php if ($erro): ?><div class="flash flash-erro" role="alert"><?= esc($erro) ?></div><?php endif; ?>

      <h3 style="margin-top:0">Dados do comprador</h3>
      <div class="field-row">
        <div class="field"><label for="nome">Nome completo *</label><input id="nome" name="nome" value="<?= esc($d['nome']) ?>" required autocomplete="name"></div>
      </div>
      <div class="field-row">
        <div class="field"><label for="email">E-mail *</label><input id="email" name="email" type="email" value="<?= esc($d['email']) ?>" required autocomplete="email"></div>
        <div class="field"><label for="telefone">Telefone</label><input id="telefone" name="telefone" value="<?= esc($d['telefone']) ?>" autocomplete="tel"></div>
      </div>
      <div class="field"><label for="cpf">CPF</label><input id="cpf" name="cpf" value="<?= esc($d['cpf']) ?>" inputmode="numeric" maxlength="14" placeholder="000.000.000-00"></div>

      <hr class="divider">
      <h3 style="margin-top:0">🏠 Endereço</h3>
      <?php $end = $endereco; require BASE_PATH . '/views/partials/form_endereco.php'; ?>

      <hr class="divider">
      <h3 style="margin-top:0">Forma de pagamento</h3>

      <div class="pay-switch">
        <?php $abas = ['credito' => 'Cartão de Crédito', 'debito' => 'Cartão de Débito', 'boleto' => 'Boleto', 'pix' => 'Pix']; ?>
        <?php foreach ($abas as $valor => $rotulo): ?>
          <input class="pay-radio" type="radio" name="metodo" id="m-<?= $valor ?>" value="<?= $valor ?>" <?= $metodo === $valor ? 'checked' : '' ?>>
        <?php endforeach; ?>

        <div class="pay-tabs">
          <?php foreach ($abas as $valor => $rotulo): ?>
            <label class="pay-tab" for="m-<?= $valor ?>"><?= $rotulo ?></label>
          <?php endforeach; ?>
        </div>

        <div class="pay-panels">
          <div class="pay-panel" id="panel-cartao">
            <div class="field"><label for="numero_cartao">Número do cartão</label><input id="numero_cartao" name="numero_cartao" placeholder="0000 0000 0000 0000" inputmode="numeric" autocomplete="cc-number" maxlength="23"></div>
            <div class="field-row">
              <div class="field"><label for="nome_cartao">Nome no cartão</label><input id="nome_cartao" name="nome_cartao" autocomplete="cc-name"></div>
              <div class="field" style="max-width:120px"><label for="validade">Validade</label><input id="validade" name="validade" placeholder="MM/AA" maxlength="7" autocomplete="cc-exp"></div>
              <div class="field" style="max-width:100px"><label for="cvv">CVV</label><input id="cvv" name="cvv" placeholder="000" maxlength="4" inputmode="numeric" autocomplete="cc-csc"></div>
            </div>
            <p class="form-note" style="text-align:left;margin:6px 0 0">Os dados do cartão são apenas conferidos e nunca ficam salvos.</p>
          </div>

          <div class="pay-panel" id="panel-boleto">
            <p style="color:var(--text-light)">O boleto será gerado após a confirmação e vence em 3 dias úteis. Os jogos são liberados na sua biblioteca assim que o pagamento for confirmado.</p>
          </div>

          <div class="pay-panel" id="panel-pix">
            <div class="qr-box"></div>
            <p style="text-align:center;color:var(--text-light)">Abra o app do seu banco, escaneie o QR Code e pague. A aprovação acontece em poucos segundos.</p>
          </div>
        </div>
      </div>

      <div class="checkout-actions">
        <a class="btn-secondary btn-link" href="<?= url('carrinho') ?>">Voltar ao carrinho</a>
        <button type="submit" class="btn-primary">Finalizar pagamento</button>
      </div>
    </div>
  </form>

  <aside class="summary-card">
    <div class="summary-header">Resumo do pedido</div>
    <div class="summary-body">
      <?php foreach ($itens as $i): ?>
        <div class="summary-row"><span><?= esc($i['titulo']) ?> × <?= (int) $i['quantidade'] ?></span><span><?= precoLabel($i['subtotal']) ?></span></div>
      <?php endforeach; ?>
      <div class="summary-row total"><span>Total</span><span><?= precoLabel($total) ?></span></div>
    </div>
  </aside>
</div>
