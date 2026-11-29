<?php
class Usuario extends Model
{
    public function buscarPorLogin(string $login): ?array
    {
        return $this->linha('SELECT * FROM usuarios WHERE email = ? OR nome_usuario = ? LIMIT 1', [$login, $login]);
    }

    public function buscarPorId(int $id): ?array
    {
        return $this->linha('SELECT * FROM usuarios WHERE id_usuarios = ?', [$id]);
    }

    /** Verifica se o e-mail/usuário já é usado por outra conta. */
    public function campoEmUso(string $campo, string $valor, int $ignorarId = 0): bool
    {
        if (!in_array($campo, ['email', 'nome_usuario'], true)) {
            return false;
        }
        return (bool) $this->linha("SELECT id_usuarios FROM usuarios WHERE $campo = ? AND id_usuarios <> ?", [$valor, $ignorarId]);
    }

    public function criar(string $usuario, string $email, string $senha, string $nascimento): int
    {
        $this->consultar(
            'INSERT INTO usuarios (nome_usuario, email, senha, data_nascimento) VALUES (?, ?, ?, ?)',
            [$usuario, $email, password_hash($senha, PASSWORD_DEFAULT), $nascimento]
        );
        return (int) $this->db->lastInsertId();
    }

    public function atualizarCampo(int $id, string $campo, string $valor): void
    {
        if (!in_array($campo, ['nome_usuario', 'email', 'data_nascimento'], true)) {
            throw new InvalidArgumentException('Campo não permitido.');
        }
        $this->consultar("UPDATE usuarios SET $campo = ? WHERE id_usuarios = ?", [$valor, $id]);
    }

    public function atualizarSenha(int $id, string $novaSenha): void
    {
        $this->consultar('UPDATE usuarios SET senha = ? WHERE id_usuarios = ?', [password_hash($novaSenha, PASSWORD_DEFAULT), $id]);
    }

    public function atualizarFoto(int $id, ?string $caminho): void
    {
        $this->consultar('UPDATE usuarios SET foto_perfil = ? WHERE id_usuarios = ?', [$caminho, $id]);
    }

    /* ---- administração ---- */

    public function listarTodos(): array
    {
        return $this->linhas(
            'SELECT u.*, (SELECT COUNT(*) FROM biblioteca b WHERE b.id_usuarios = u.id_usuarios) AS jogos
             FROM usuarios u ORDER BY u.criado_em DESC'
        );
    }

    public function definirStatus(int $id, string $status): void
    {
        if (!in_array($status, ['ativo', 'inativo', 'banido'], true)) {
            throw new InvalidArgumentException('Status inválido.');
        }
        $this->consultar('UPDATE usuarios SET status = ? WHERE id_usuarios = ? AND is_admin = 0', [$status, $id]);
    }
}
