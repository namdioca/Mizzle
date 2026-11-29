<?php
/** Classe base dos models: entrega a conexão PDO e atalhos para consultas. */
abstract class Model
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::conexao();
    }

    protected function consultar(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    protected function linha(string $sql, array $params = []): ?array
    {
        return $this->consultar($sql, $params)->fetch() ?: null;
    }

    protected function linhas(string $sql, array $params = []): array
    {
        return $this->consultar($sql, $params)->fetchAll();
    }
}
