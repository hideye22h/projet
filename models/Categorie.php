<?php

class Categorie
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = getPDO();
    }

    public function all()
    {
        return $this->pdo->query('SELECT * FROM categories ORDER BY nom')->fetchAll();
    }

    public function create(string $nom): bool
    {
        $stmt = $this->pdo->prepare('INSERT INTO categories (nom) VALUES (?)');
        return $stmt->execute([$nom]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM categories WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function count(): int
    {
        return (int)$this->pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
    }
}


