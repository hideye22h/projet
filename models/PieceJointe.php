<?php

class PieceJointe
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = getPDO();
    }

    public function forReclamation(int $reclamationId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM pieces_jointes WHERE reclamation_id = ?'
        );
        $stmt->execute([$reclamationId]);
        return $stmt->fetchAll();
    }

    public function create(int $reclamationId, string $filename): bool
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO pieces_jointes (reclamation_id,fichier) VALUES (?,?)'
        );
        return $stmt->execute([$reclamationId, $filename]);
    }
}


