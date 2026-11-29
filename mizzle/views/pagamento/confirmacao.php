<?php $boleto = $pedido['metodo'] === 'boleto' && $pedido['status'] === 'pendente'; ?>
<div class="confirm-card">
  <div class="confirm-check"><?= $boleto ? '⏳' : '✓' ?></div>
  <h1><?= $boleto ? 'Pedido registrado!' : 'Pedido realizado com sucesso!' ?></h1>
  <p>Obrigado por comprar na Mizzle, <?= esc(usuarioLogado()['nome_usuario']) ?>!
    <?php if ($boleto): ?>
      Pague o boleto em até 3 dias úteis; assim que o pagamento for confirmado, seus jogos serão liberados na sua biblioteca.
    <?php else: ?>
      Seu pedido foi registrado e os jogos já estão disponíveis na sua biblioteca.
    <?php endif; ?>
  </p>
  <div class="confirm-order-id">Pedido nº <?= (int) $pedido['id_pedidos'] ?></div>
  <p style="color:var(--text-light)">
    <?php foreach ($pedido['itens'] as $i): ?>
      <?= esc($i['titulo']) ?> × <?= (int) $i['quantidade'] ?><br>
    <?php endforeach; ?>
  </p>
  <p style="color:var(--text-light)"><?= $boleto ? 'Total a pagar' : 'Total pago' ?>: <strong><?= precoLabel($pedido['valor_total']) ?></strong></p>
  <a class="btn-primary btn-link" style="margin-top:16px" href="<?= url($boleto ? 'home' : 'biblioteca') ?>"><?= $boleto ? 'Ir para o início' : 'Ir para minha biblioteca' ?></a>
</div>
