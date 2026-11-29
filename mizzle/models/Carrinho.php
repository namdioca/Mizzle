<?php
class Carrinho extends Model
{
    private function idCarrinho(int $idUsuario): int
    {
        $this->consultar('INSERT IGNORE INTO carrinho (id_usuarios) VALUES (?)', [$idUsuario]);
        return (int) $this->linha('SELECT id_carrinho FROM carrinho WHERE id_usuarios = ?', [$idUsuario])['id_carrinho'];
    }

    public function itens(int $idUsuario): array
    {
        return $this->linhas(
            'SELECT ci.quantidade, j.id_jogos, j.titulo, j.preco, j.cor, j.emoji, j.imagem,
                    j.classificacao_etaria AS faixa, c.slug AS categoria, (ci.quantidade * j.preco) AS subtotal
             FROM carrinho_itens ci
             JOIN carrinho k ON k.id_carrinho = ci.id_carrinho
             JOIN jogos j ON j.id_jogos = ci.id_jogos
             LEFT JOIN jogos_categorias jc ON jc.id_jogos = j.id_jogos
             LEFT JOIN categorias c ON c.id_categorias = jc.id_categorias
             WHERE k.id_usuarios = ? AND j.ativo = 1
             ORDER BY ci.id_carrinhoItens',
            [$idUsuario]
        );
    }

    public function quantidade(int $idUsuario): int
    {
        $linha = $this->linha(
            'SELECT COALESCE(SUM(ci.quantidade), 0) AS q FROM carrinho_itens ci
             JOIN carrinho k ON k.id_carrinho = ci.id_carrinho WHERE k.id_usuarios = ?',
            [$idUsuario]
        );
        return (int) $linha['q'];
    }

    public function adicionar(int $idUsuario, int $idJogo): void
    {
        $this->consultar(
            'INSERT INTO carrinho_itens (id_carrinho, id_jogos, quantidade) VALUES (?, ?, 1)
             ON DUPLICATE KEY UPDATE quantidade = quantidade + 1',
            [$this->idCarrinho($idUsuario), $idJogo]
        );
    }

    /** Define a quantidade; 0 (ou menos) remove o item. Só mexe no carrinho do próprio usuário. */
    public function definirQuantidade(int $idUsuario, int $idJogo, int $qtd): void
    {
        $idCarrinho = $this->idCarrinho($idUsuario);
        if ($qtd <= 0) {
            $this->consultar('DELETE FROM carrinho_itens WHERE id_carrinho = ? AND id_jogos = ?', [$idCarrinho, $idJogo]);
            return;
        }
        $this->consultar('UPDATE carrinho_itens SET quantidade = ? WHERE id_carrinho = ? AND id_jogos = ?', [min($qtd, 99), $idCarrinho, $idJogo]);
    }

    public function esvaziar(int $idUsuario): void
    {
        $this->consultar('DELETE FROM carrinho_itens WHERE id_carrinho = ?', [$this->idCarrinho($idUsuario)]);
    }

    public static function total(array $itens): float
    {
        return array_sum(array_map(fn ($i) => (float) $i['subtotal'], $itens));
    }
}
