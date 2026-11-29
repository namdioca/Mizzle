<?php
class Biblioteca extends Model
{
    public function jogosDoUsuario(int $idUsuario): array
    {
        return $this->linhas(
            'SELECT j.id_jogos, j.titulo, j.cor, j.emoji, j.imagem, j.classificacao_etaria AS faixa, b.data_compra
             FROM biblioteca b JOIN jogos j ON j.id_jogos = b.id_jogos
             WHERE b.id_usuarios = ? ORDER BY b.data_compra DESC, j.titulo',
            [$idUsuario]
        );
    }

    public function possui(int $idUsuario, int $idJogo): bool
    {
        return (bool) $this->linha('SELECT 1 AS x FROM biblioteca WHERE id_usuarios = ? AND id_jogos = ?', [$idUsuario, $idJogo]);
    }

    public function jogoDoUsuario(int $idUsuario, int $idJogo): ?array
    {
        return $this->linha(
            'SELECT j.id_jogos, j.titulo, j.emoji, j.cor, j.imagem FROM biblioteca b JOIN jogos j ON j.id_jogos = b.id_jogos
             WHERE b.id_usuarios = ? AND b.id_jogos = ?',
            [$idUsuario, $idJogo]
        );
    }
}
