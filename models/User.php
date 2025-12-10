<?php

class User
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = getPDO();
    }

    public function findByEmail(string $email)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function findById(int $id)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function updateProfile(int $id, string $nom, string $email): bool
    {
        $stmt = $this->pdo->prepare('UPDATE users SET nom = ?, email = ? WHERE id = ?');
        return $stmt->execute([$nom, $email, $id]);
    }

    public function updatePassword(int $id, string $hashed): bool
    {
        $stmt = $this->pdo->prepare('UPDATE users SET mot_de_passe = ? WHERE id = ?');
        return $stmt->execute([$hashed, $id]);
    }

    public function updateAvatar(int $id, string $avatar): bool
    {
        $stmt = $this->pdo->prepare('UPDATE users SET avatar = ? WHERE id = ?');
        return $stmt->execute([$avatar, $id]);
    }

    // Admin CRUD
    public function all()
    {
        return $this->pdo->query('SELECT * FROM users ORDER BY created_at DESC')->fetchAll();
    }

    public function create(array $data): bool
    {
        $stmt = $this->pdo->prepare('INSERT INTO users (nom,email,mot_de_passe,role) VALUES (?,?,?,?)');
        return $stmt->execute([
            $data['nom'],
            $data['email'],
            $data['mot_de_passe'],
            $data['role'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        // If password is provided, update it, otherwise keep old
        if (!empty($data['mot_de_passe'])) {
            $sql = 'UPDATE users SET nom = ?, email = ?, role = ?, mot_de_passe = ? WHERE id = ?';
            $params = [$data['nom'], $data['email'], $data['role'], $data['mot_de_passe'], $id];
        } else {
            $sql = 'UPDATE users SET nom = ?, email = ?, role = ? WHERE id = ?';
            $params = [$data['nom'], $data['email'], $data['role'], $id];
        }
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM users WHERE id = ?');
        return $stmt->execute([$id]);
    }
    public function findByRole(string $role)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE role = ?');
        $stmt->execute([$role]);
        return $stmt->fetchAll();
    }
    public function statsForDashboard(): array
    {
        $total = $this->pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();

        $roles = $this->pdo->query('SELECT role, COUNT(*) as count FROM users GROUP BY role')->fetchAll(PDO::FETCH_KEY_PAIR);

        // Weekly registrations (last 7 days)
        $start = (new DateTime())->modify('-6 days')->format('Y-m-d');
        $weekly = $this->pdo->query(
            "SELECT DATE(created_at) as date, COUNT(*) as count 
             FROM users 
             WHERE created_at >= '$start 00:00:00' 
             GROUP BY DATE(created_at) 
             ORDER BY date ASC"
        )->fetchAll(PDO::FETCH_KEY_PAIR);

        return [
            'total' => $total,
            'roles' => $roles,
            'weekly' => $weekly
        ];
    }
}


