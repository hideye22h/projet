<?php

class Commentaire
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = getPDO();
    }

    public function forReclamation(int $reclamationId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT c.*, u.nom AS user_nom, u.role 
             FROM commentaires c
             JOIN users u ON c.user_id = u.id
             WHERE c.reclamation_id = ?
             ORDER BY c.date ASC'
        );
        $stmt->execute([$reclamationId]);
        return $stmt->fetchAll();
    }

    public function create(int $reclamationId, int $userId, string $message): bool
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO commentaires (reclamation_id,user_id,message) VALUES (?,?,?)'
        );
        return $stmt->execute([$reclamationId, $userId, $message]);
    }
}


