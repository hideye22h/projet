<?php
require_once __DIR__ . '/../config/config.php';

try {
    $pdo = getPDO();
    // Check if column exists
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'avatar'");
    if ($stmt->fetch()) {
        echo "La colonne avatar existe déjà.<br>";
    } else {
        $pdo->exec("ALTER TABLE users ADD COLUMN avatar VARCHAR(255) DEFAULT NULL");
        echo "Colonne avatar ajoutée avec succès.<br>";
    }
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}
