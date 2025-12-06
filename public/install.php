<?php
// Script d'installation rapide pour exécuter le SQL automatiquement
// URL : http://localhost/projet_html/public/install.php

require_once __DIR__ . '/../config/config.php';

try {
    $pdo = getPDO();

    // Charger le SQL depuis le fichier
    $sqlFile = __DIR__ . '/../config/database.sql';
    if (!file_exists($sqlFile)) {
        throw new RuntimeException("Fichier SQL introuvable : config/database.sql");
    }

    $sql = file_get_contents($sqlFile);
    $pdo->exec($sql);

    // Sécuriser la présence des trois comptes de base même si le SQL plus haut n'a pas tout fait
    $stmt = $pdo->prepare(
        "INSERT INTO users (nom,email,mot_de_passe,role) VALUES 
        ('Admin Principal','admin@reclamapp.local', SHA2('admin123',256),'admin')
        ON DUPLICATE KEY UPDATE nom = VALUES(nom)"
    );
    $stmt->execute();

    $stmt = $pdo->prepare(
        "INSERT INTO users (nom,email,mot_de_passe,role) VALUES 
        ('Client Test','client@test.local', SHA2('client123',256),'reclamant')
        ON DUPLICATE KEY UPDATE nom = VALUES(nom)"
    );
    $stmt->execute();

    $stmt = $pdo->prepare(
        "INSERT INTO users (nom,email,mot_de_passe,role) VALUES 
        ('Agent Test','agent@test.local', SHA2('agent123',256),'gestionnaire')
        ON DUPLICATE KEY UPDATE nom = VALUES(nom)"
    );
    $stmt->execute();

    echo "<h2>Installation terminée avec succès ✅</h2>";
    echo "<p>Les tables ont été créées dans la base <strong>" . htmlspecialchars(DB_NAME) . "</strong>.</p>";
    echo "<p>Les comptes suivants ont été créés/actualisés :</p>";
    echo "<ul>";
    echo "<li>Admin : <strong>admin@reclamapp.local / admin123</strong></li>";
    echo "<li>Réclamant : <strong>client@test.local / client123</strong></li>";
    echo "<li>Gestionnaire : <strong>agent@test.local / agent123</strong></li>";
    echo "</ul>";
    echo "<p>Vous pouvez maintenant aller sur <a href='index.php'>la page de connexion</a>.</p>";
} catch (Throwable $e) {
    http_response_code(500);
    echo "<h2>Erreur lors de l'installation ❌</h2>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
}


