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
            'INSERT INTO reclamations (user_id,categorie_id,objet,description,statut,priorite) 
             VALUES (?,?,?,?,?,?)'
        );
        $stmt->execute([
            $data['user_id'],
            $data['categorie_id'],
            $data['objet'],
            $data['description'],
            'En attente',
            $data['priorite'] ?? 'low',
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
    public function allWithCategorie(): array
    {
        $sql = "SELECT 
                r.id,
                r.objet,
                r.description,
                r.statut,
                r.date_soumission,
                c.nom AS categorie  -- <- ici on récupère le nom de la catégorie
            FROM reclamations r
            LEFT JOIN categories c ON r.categorie_id = c.id
            ORDER BY r.date_soumission DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // Statistiques par statut
    public function getStatusDistribution(): array
    {
        $stmt = $this->pdo->query('SELECT statut, COUNT(*) AS total FROM reclamations GROUP BY statut');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Statistiques par catégorie
    public function getCategoryDistribution(): array
    {
        $stmt = $this->pdo->query(
            "SELECT c.nom AS categorie, COUNT(r.id) AS total
         FROM categories c
         LEFT JOIN reclamations r ON r.categorie_id = c.id
         GROUP BY c.id"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function allFiltered(?string $statut, ?int $categorieId, ?string $dateMin = null, ?string $dateMax = null, ?int $isSeen = null, ?string $priorite = null): array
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
        if ($isSeen !== null) {
            $sql .= ' AND r.is_seen = ?';
            $params[] = $isSeen;
        }
        if ($priorite) {
            $sql .= ' AND r.priorite = ?';
            $params[] = $priorite;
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

    public function markAsSeen(int $id): bool
    {
        $stmt = $this->pdo->prepare("UPDATE reclamations SET is_seen = 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function markSeenByStatut(string $statut): bool
    {
        $stmt = $this->pdo->prepare("UPDATE reclamations SET is_seen = 1 WHERE statut = ? AND is_seen = 0");
        return $stmt->execute([$statut]);
    }

    public function stats(): array
    {
        $total = $this->pdo->query('SELECT COUNT(*) AS c FROM reclamations')->fetch()['c'] ?? 0;

        // Count specific statuses - ONLY UNSEEN for 'En attente' notification?
        // User said: "affiche selement le nombre de neveau reclamation pas vue"
        // So 'en_attente' key here should represent the NOTIFICATION count.
        // It's maybe better to have a separate key 'notifications' or reuse 'en_attente' but clarify intent.
        // Given existing code uses $catStats['en_attente'], I will piggyback on that but change the query.

        $enAttente = $this->pdo->query(
            "SELECT COUNT(*) AS c FROM reclamations WHERE statut = 'En attente' AND is_seen = 0"
        )->fetch()['c'] ?? 0;

        $enCours = $this->pdo->query(
            "SELECT COUNT(*) AS c FROM reclamations WHERE statut = 'En cours'"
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
            'en_attente' => $enAttente,
            'en_cours' => $enCours + $enAttente, // Keep legacy overlap if needed, or better sep. standard is usually separate. 
            // Original code grouped them: "statut IN ('En attente','En cours')"
            // Let's keep 'en_cours' broadly defined if that's what the dashboard expects for "Active", 
            // OR strictly 'En cours'.
            // Looking at the dashboard read in Step 27: "$catStats = $reclamModel->stats(); // <-- ça donne le vrai total et stats"
            // And Step 40 view: shows only 'Total réclamations'. 
            // Let's provide Granular keys.
            'active_grouped' => $enCours + $enAttente, // For backward compat if used elsewhere? 
            'fermees' => $fermees,
            'par_categorie' => $parCategorie,
        ];
    }

    public function timeSeries(int $days = 30): array
    {
        $start = (new DateTime())->modify("-{$days} days")->format('Y-m-d 00:00:00');
        $stmt = $this->pdo->prepare(
            'SELECT DATE(date_soumission) AS d, COUNT(*) AS total
             FROM reclamations
             WHERE date_soumission >= ?
             GROUP BY DATE(date_soumission)
             ORDER BY DATE(date_soumission) ASC'
        );
        $stmt->execute([$start]);
        return $stmt->fetchAll();
    }

    public function statusDistribution(): array
    {
        $stmt = $this->pdo->query('SELECT statut, COUNT(*) AS total FROM reclamations GROUP BY statut');
        return $stmt->fetchAll();
    }

    public function categoryDistributionByClient(): array
    {
        // Get categories
        $cats = $this->pdo->query('SELECT id, nom FROM categories ORDER BY nom')->fetchAll();

        // Get clients
        $clients = $this->pdo->query("SELECT id, nom FROM users WHERE role = 'reclamant' ORDER BY nom")->fetchAll();

        // Counts per client per category
        $sql = 'SELECT r.user_id, u.nom AS user_nom, c.id AS categorie_id, c.nom AS categorie_nom, COUNT(r.id) AS total
                FROM reclamations r
                JOIN categories c ON r.categorie_id = c.id
                JOIN users u ON r.user_id = u.id
                GROUP BY r.user_id, c.id';
        $rows = $this->pdo->query($sql)->fetchAll();

        $data = [];
        foreach ($rows as $row) {
            $uid = $row['user_id'];
            $cid = $row['categorie_id'];
            $data[$uid][$cid] = (int)$row['total'];
        }

        // Overall totals (all clients)
        $overallRows = $this->pdo->query('SELECT c.id AS categorie_id, c.nom AS categorie_nom, COUNT(r.id) AS total FROM categories c LEFT JOIN reclamations r ON r.categorie_id = c.id GROUP BY c.id')->fetchAll();
        $overall = [];
        foreach ($overallRows as $r) {
            $overall[$r['categorie_id']] = (int)$r['total'];
        }

        return [
            'categories' => $cats,
            'clients' => $clients,
            'data' => $data,
            'overall' => $overall,
        ];
    }
    public function getUserStats(int $userId): array
    {
        // Total
        $total = $this->pdo->prepare("SELECT COUNT(*) FROM reclamations WHERE user_id = ?");
        $total->execute([$userId]);
        $totalCount = $total->fetchColumn();

        // En cours
        $active = $this->pdo->prepare("SELECT COUNT(*) FROM reclamations WHERE user_id = ? AND statut = 'En cours'");
        $active->execute([$userId]);
        $activeCount = $active->fetchColumn();

        // Fermée
        $closed = $this->pdo->prepare("SELECT COUNT(*) FROM reclamations WHERE user_id = ? AND statut = 'Fermée'");
        $closed->execute([$userId]);
        $closedCount = $closed->fetchColumn();

        return [
            'total' => $totalCount,
            'en_cours' => $activeCount,
            'fermee' => $closedCount
        ];
    }
}
