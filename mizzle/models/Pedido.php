<?php
class Pedido extends Model
{
    /**
     * Fecha o pedido com os itens do carrinho.
     * Cartão/Pix: pagamento aprovado e jogos liberados na hora.
     * Boleto: pedido e pagamento ficam pendentes até o administrador confirmar.
     */
    public function fechar(int $idUsuario, array $itens, string $metodo): int
    {
        $aprovado = $metodo !== 'boleto';
        $this->db->beginTransaction();
        try {
            $total = Carrinho::total($itens);
            $this->consultar(
                'INSERT INTO pedidos (id_usuarios, data_pedido, valor_total, status) VALUES (?, CURDATE(), ?, ?)',
                [$idUsuario, $total, $aprovado ? 'pago' : 'pendente']
            );
            $idPedido = (int) $this->db->lastInsertId();

            foreach ($itens as $i) {
                $this->consultar(
                    'INSERT INTO pedido_itens (id_pedidos, id_jogos, quantidade, preco_unitario) VALUES (?, ?, ?, ?)',
                    [$idPedido, $i['id_jogos'], $i['quantidade'], $i['preco']]
                );
            }
            $this->consultar(
                'INSERT INTO pagamentos (id_pedidos, data_pagamento, metodo, status) VALUES (?, CURDATE(), ?, ?)',
                [$idPedido, $metodo, $aprovado ? 'aprovado' : 'pendente']
            );
            if ($aprovado) {
                $this->liberarJogos($idPedido, $idUsuario);
            }
            $this->db->commit();
            return $idPedido;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    private function liberarJogos(int $idPedido, int $idUsuario): void
    {
        $this->consultar(
            'INSERT INTO biblioteca (id_usuarios, id_jogos, data_compra)
             SELECT ?, id_jogos, CURDATE() FROM pedido_itens WHERE id_pedidos = ?
             ON DUPLICATE KEY UPDATE data_compra = biblioteca.data_compra',
            [$idUsuario, $idPedido]
        );
    }

    /** Administrador confirma o pagamento de um boleto: aprova e libera os jogos. */
    public function confirmarPagamento(int $idPedido): bool
    {
        $pedido = $this->linha("SELECT id_usuarios FROM pedidos WHERE id_pedidos = ? AND status = 'pendente'", [$idPedido]);
        if (!$pedido) {
            return false;
        }
        $this->db->beginTransaction();
        try {
            $this->consultar("UPDATE pedidos SET status = 'pago' WHERE id_pedidos = ?", [$idPedido]);
            $this->consultar("UPDATE pagamentos SET status = 'aprovado', data_pagamento = CURDATE() WHERE id_pedidos = ?", [$idPedido]);
            $this->liberarJogos($idPedido, (int) $pedido['id_usuarios']);
            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function buscarDoUsuario(int $idPedido, int $idUsuario): ?array
    {
        $pedido = $this->linha(
            'SELECT p.*, pg.metodo, pg.status AS status_pagamento FROM pedidos p
             LEFT JOIN pagamentos pg ON pg.id_pedidos = p.id_pedidos
             WHERE p.id_pedidos = ? AND p.id_usuarios = ?',
            [$idPedido, $idUsuario]
        );
        if ($pedido) {
            $pedido['itens'] = $this->linhas(
                'SELECT pi.quantidade, pi.preco_unitario, j.titulo FROM pedido_itens pi
                 JOIN jogos j ON j.id_jogos = pi.id_jogos WHERE pi.id_pedidos = ?',
                [$idPedido]
            );
        }
        return $pedido;
    }

    public function listarTodos(): array
    {
        return $this->linhas(
            'SELECT p.id_pedidos, p.data_pedido, p.valor_total, p.status, u.nome_usuario, u.email, pg.metodo, pg.status AS status_pagamento
             FROM pedidos p JOIN usuarios u ON u.id_usuarios = p.id_usuarios
             LEFT JOIN pagamentos pg ON pg.id_pedidos = p.id_pedidos
             ORDER BY p.id_pedidos DESC'
        );
    }
}
