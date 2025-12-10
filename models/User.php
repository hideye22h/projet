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
}


