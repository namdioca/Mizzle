<?php
class Suporte extends Model
{
    public const CATEGORIAS = ['Pagamento', 'Conta', 'Produto'];
    public const STATUS = ['Aberto', 'Pendente', 'Resolvido', 'Fechado'];

    public function criar(int $idUsuario, string $assunto, string $descricao, string $categoria): int
    {
        $this->consultar('INSERT INTO suporte (id_usuarios, assunto, descricao, categoria) VALUES (?, ?, ?, ?)', [$idUsuario, $assunto, $descricao, $categoria]);
        return (int) $this->db->lastInsertId();
    }

    public function listarDoUsuario(int $idUsuario): array
    {
        return $this->linhas('SELECT * FROM suporte WHERE id_usuarios = ? ORDER BY data_abertura DESC', [$idUsuario]);
    }

    public function listarTodos(): array
    {
        return $this->linhas(
            'SELECT s.*, u.nome_usuario, u.email FROM suporte s JOIN usuarios u ON u.id_usuarios = s.id_usuarios
             ORDER BY FIELD(s.status, "Aberto", "Pendente", "Resolvido", "Fechado"), s.data_abertura DESC'
        );
    }

    /** Busca o chamado. Se $idUsuario for informado, só retorna se pertencer a ele. */
    public function buscar(int $id, ?int $idUsuario = null): ?array
    {
        $sql = 'SELECT s.*, u.nome_usuario, u.email FROM suporte s JOIN usuarios u ON u.id_usuarios = s.id_usuarios WHERE s.id_suporte = ?';
        $params = [$id];
        if ($idUsuario !== null) {
            $sql .= ' AND s.id_usuarios = ?';
            $params[] = $idUsuario;
        }
        return $this->linha($sql, $params);
    }

    public function mensagens(int $id): array
    {
        return $this->linhas(
            'SELECT m.mensagem, m.data_envio, u.nome_usuario, u.is_admin FROM suporte_mensagens m
             JOIN usuarios u ON u.id_usuarios = m.id_usuarios WHERE m.id_suporte = ? ORDER BY m.data_envio, m.id_mensagens',
            [$id]
        );
    }

    /** Registra uma resposta. Resposta da equipe deixa o chamado "Pendente" (aguardando o usuário); do usuário reabre. */
    public function responder(int $id, int $idUsuario, string $mensagem, bool $daEquipe): void
    {
        $this->consultar('INSERT INTO suporte_mensagens (id_suporte, id_usuarios, mensagem) VALUES (?, ?, ?)', [$id, $idUsuario, $mensagem]);
        $this->definirStatus($id, $daEquipe ? 'Pendente' : 'Aberto');
    }

    public function definirStatus(int $id, string $status): void
    {
        if (!in_array($status, self::STATUS, true)) {
            throw new InvalidArgumentException('Status inválido.');
        }
        $this->consultar(
            'UPDATE suporte SET status = ?, data_fechamento = ' . (in_array($status, ['Resolvido', 'Fechado'], true) ? 'NOW()' : 'NULL') . ' WHERE id_suporte = ?',
            [$status, $id]
        );
    }
}
