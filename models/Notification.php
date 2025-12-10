<?php

class Notification
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = getPDO();
    }

    // Créer une notification
    public function create(int $destinataireId, string $type, int $referenceId, string $message): bool
    {
        $stmt = $this->pdo->prepare('INSERT INTO notifications (destinataire_id, type, reference_id, message) VALUES (?, ?, ?, ?)');
        return $stmt->execute([$destinataireId, $type, $referenceId, $message]);
    }

    // Récupérer les notifications d'un utilisateur
    public function getAllForUser(int $userId)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM notifications WHERE destinataire_id = ? ORDER BY date_creation DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    // Compter les notifications non lues
    public function countUnread(int $userId): int
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM notifications WHERE destinataire_id = ? AND lu = 0');
        $stmt->execute([$userId]);
        return (int)$stmt->fetchColumn();
    }

    // Marquer les notifications comme lues
    public function markAsRead(int $userId): bool
    {
        $stmt = $this->pdo->prepare('UPDATE notifications SET lu = 1 WHERE destinataire_id = ? AND lu = 0');
        return $stmt->execute([$userId]);
    }
}
