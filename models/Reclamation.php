<?php

class Reclamation
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = getPDO();
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO reclamations (user_id,categorie_id,objet,description,statut) 
             VALUES (?,?,?,?,?)'
        );
        $stmt->execute([
            $data['user_id'],
            $data['categorie_id'],
            $data['objet'],
            $data['description'],
            'En attente',
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function forUser(int $userId)
    {
        $stmt = $this->pdo->prepare(
            'SELECT r.*, c.nom AS categorie_nom 
             FROM reclamations r 
             JOIN categories c ON r.categorie_id = c.id 
             WHERE r.user_id = ? 
             ORDER BY r.date_soumission DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function allFiltered(?string $statut, ?int $categorieId, ?string $dateMin = null, ?string $dateMax = null): array
    {
        $sql = 'SELECT r.*, u.nom AS user_nom, c.nom AS categorie_nom 
                FROM reclamations r
                JOIN users u ON r.user_id = u.id
                JOIN categories c ON r.categorie_id = c.id
                WHERE 1=1';
        $params = [];
        if ($statut) {
            $sql .= ' AND r.statut = ?';
            $params[] = $statut;
        }
        if ($categorieId) {
            $sql .= ' AND r.categorie_id = ?';
            $params[] = $categorieId;
        }
        if ($dateMin) {
            $sql .= ' AND r.date_soumission >= ?';
            $params[] = $dateMin . ' 00:00:00';
        }
        if ($dateMax) {
            $sql .= ' AND r.date_soumission <= ?';
            $params[] = $dateMax . ' 23:59:59';
        }
        $sql .= ' ORDER BY r.date_soumission DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id)
    {
        $stmt = $this->pdo->prepare(
            'SELECT r.*, u.nom AS user_nom, u.email AS user_email, c.nom AS categorie_nom
             FROM reclamations r
             JOIN users u ON r.user_id = u.id
             JOIN categories c ON r.categorie_id = c.id
             WHERE r.id = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function updateStatut(int $id, string $nouveauStatut, ?string $ancienStatut = null): bool
    {
        $this->pdo->beginTransaction();
        try {
            if ($ancienStatut === null) {
                $stmt = $this->pdo->prepare('SELECT statut FROM reclamations WHERE id = ? FOR UPDATE');
                $stmt->execute([$id]);
                $row = $stmt->fetch();
                $ancienStatut = $row['statut'] ?? null;
            }

            $stmt = $this->pdo->prepare('UPDATE reclamations SET statut = ? WHERE id = ?');
            $stmt->execute([$nouveauStatut, $id]);

            $stmtHist = $this->pdo->prepare(
                'INSERT INTO historique_statuts (reclamation_id,ancien_statut,nouveau_statut) VALUES (?,?,?)'
            );
            $stmtHist->execute([$id, $ancienStatut, $nouveauStatut]);

            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public function stats(): array
    {
        $total = $this->pdo->query('SELECT COUNT(*) AS c FROM reclamations')->fetch()['c'] ?? 0;
        $enCours = $this->pdo->query(
            "SELECT COUNT(*) AS c FROM reclamations WHERE statut IN ('En attente','En cours')"
        )->fetch()['c'] ?? 0;
        $fermees = $this->pdo->query(
            "SELECT COUNT(*) AS c FROM reclamations WHERE statut = 'Fermée'"
        )->fetch()['c'] ?? 0;
        $parCategorie = $this->pdo->query(
            'SELECT c.nom, COUNT(r.id) AS total 
             FROM categories c 
             LEFT JOIN reclamations r ON r.categorie_id = c.id
             GROUP BY c.id'
        )->fetchAll();

        return [
            'total' => $total,
            'en_cours' => $enCours,
            'fermees' => $fermees,
            'par_categorie' => $parCategorie,
        ];
    }
}


