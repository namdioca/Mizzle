<?php
class Jogo extends Model
{
    private const BASE = 'SELECT j.id_jogos, j.codigo, j.titulo, j.descricao, j.preco, j.classificacao_etaria AS faixa,
                                 j.imagem, j.cor, j.emoji, j.destaque, j.ativo, j.criado_em,
                                 d.nome AS desenvolvedor, c.slug AS categoria, c.nome AS categoria_nome
                          FROM jogos j
                          JOIN desenvolvedoras d ON d.id_desenvolvedoras = j.id_desenvolvedoras
                          LEFT JOIN jogos_categorias jc ON jc.id_jogos = j.id_jogos
                          LEFT JOIN categorias c ON c.id_categorias = jc.id_categorias';

    /** Lista jogos ativos. Filtros: faixa, busca (título/categoria/desenvolvedora), categoria, destaque. */
    public function listar(array $filtros = []): array
    {
        $where = ['j.ativo = 1'];
        $params = [];

        if (!empty($filtros['faixa'])) {
            $where[] = 'j.classificacao_etaria = ?';
            $params[] = $filtros['faixa'];
        }
        if (!empty($filtros['categoria'])) {
            $where[] = 'c.slug = ?';
            $params[] = $filtros['categoria'];
        }
        if (!empty($filtros['destaque'])) {
            $where[] = 'j.destaque = 1';
        }
        if (!empty($filtros['busca'])) {
            $like = '%' . addcslashes($filtros['busca'], '%_\\') . '%';
            $where[] = '(j.titulo LIKE ? OR c.nome LIKE ? OR c.slug LIKE ? OR d.nome LIKE ?)';
            array_push($params, $like, $like, $like, $like);
        }

        return $this->linhas(self::BASE . ' WHERE ' . implode(' AND ', $where) . ' ORDER BY c.nome, j.titulo', $params);
    }

    public function buscarPorId(int $id, bool $somenteAtivo = true): ?array
    {
        $sql = self::BASE . ' WHERE j.id_jogos = ?' . ($somenteAtivo ? ' AND j.ativo = 1' : '');
        return $this->linha($sql, [$id]);
    }

    /** Agrupa uma lista de jogos por categoria, na ordem definida em CATEGORIAS. */
    public static function agruparPorCategoria(array $jogos): array
    {
        $grupos = [];
        foreach ($jogos as $j) {
            $grupos[$j['categoria'] ?? 'outros'][] = $j;
        }
        $ordenado = [];
        foreach (array_keys(CATEGORIAS) as $slug) {
            if (isset($grupos[$slug])) {
                $ordenado[$slug] = $grupos[$slug];
            }
        }
        return $ordenado + $grupos;
    }

    /* ---- administração ---- */

    public function listarTodosAdmin(): array
    {
        return $this->linhas(self::BASE . ' ORDER BY j.id_jogos DESC');
    }

    public function salvar(?int $id, array $d): int
    {
        $idDev = $this->desenvolvedoraId($d['desenvolvedor']);
        $idCat = $this->categoriaId($d['categoria']);

        $this->db->beginTransaction();
        try {
            if ($id) {
                $this->consultar(
                    'UPDATE jogos SET id_desenvolvedoras = ?, titulo = ?, descricao = ?, preco = ?, classificacao_etaria = ?,
                            imagem = COALESCE(?, imagem), destaque = ?, ativo = 1 WHERE id_jogos = ?',
                    [$idDev, $d['titulo'], $d['descricao'], $d['preco'], $d['faixa'], $d['imagem'], $d['destaque'], $id]
                );
                $this->consultar('DELETE FROM jogos_categorias WHERE id_jogos = ?', [$id]);
            } else {
                $this->consultar(
                    'INSERT INTO jogos (id_desenvolvedoras, titulo, descricao, preco, classificacao_etaria, imagem, cor, emoji, destaque)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    [$idDev, $d['titulo'], $d['descricao'], $d['preco'], $d['faixa'], $d['imagem'],
                     PALETA_CAPAS[array_rand(PALETA_CAPAS)], '🎮', $d['destaque']]
                );
                $id = (int) $this->db->lastInsertId();
            }
            $this->consultar('INSERT INTO jogos_categorias (id_jogos, id_categorias) VALUES (?, ?)', [$id, $idCat]);
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
        return $id;
    }

    /** Exclui o jogo; se já foi vendido, apenas o oculta do catálogo (preserva histórico e bibliotecas). */
    public function remover(int $id): string
    {
        $vendido = $this->linha('SELECT 1 AS x FROM pedido_itens WHERE id_jogos = ? UNION SELECT 1 FROM biblioteca WHERE id_jogos = ? LIMIT 1', [$id, $id]);
        if ($vendido) {
            $this->consultar('UPDATE jogos SET ativo = 0 WHERE id_jogos = ?', [$id]);
            return 'oculto';
        }
        $this->consultar('DELETE FROM jogos WHERE id_jogos = ?', [$id]);
        return 'excluido';
    }

    private function desenvolvedoraId(string $nome): int
    {
        $this->consultar('INSERT INTO desenvolvedoras (nome) VALUES (?) ON DUPLICATE KEY UPDATE id_desenvolvedoras = LAST_INSERT_ID(id_desenvolvedoras)', [$nome]);
        return (int) $this->db->lastInsertId();
    }

    private function categoriaId(string $slug): int
    {
        $linha = $this->linha('SELECT id_categorias FROM categorias WHERE slug = ?', [$slug]);
        if (!$linha) {
            throw new InvalidArgumentException('Categoria inválida.');
        }
        return (int) $linha['id_categorias'];
    }
}
