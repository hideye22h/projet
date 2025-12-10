<?php
// Simple script to add 'priorite' column
// Place this in the PROJECT ROOT (c:\xampp\htdocs\projet\migrate_urgency.php)

require_once 'config/config.php';

echo "<h1>Migration de la base de données</h1>";

try {
    $pdo = getPDO();
    echo "✅ Connexion BDD réussie.<br>";
    
    // Check if column exists
    $stmt = $pdo->query("SHOW COLUMNS FROM reclamations LIKE 'priorite'");
    if ($stmt->fetch()) {
        echo "ℹ️ La colonne 'priorite' existe déjà.<br>";
    } else {
        $sql = "ALTER TABLE reclamations ADD COLUMN priorite VARCHAR(20) DEFAULT 'low'";
        $pdo->exec($sql);
        echo "✅ Colonne 'priorite' ajoutée avec succès.<br>";
        
        // Update existing rows
        $pdo->exec("UPDATE reclamations SET priorite = 'low' WHERE priorite IS NULL");
        echo "✅ Anciennes réclamations mises à jour (priorite='low').<br>";
    }
    
    echo "<br><strong>Migration terminée ! Vous pouvez utiliser l'application.</strong>";
    echo "<br><a href='index.php'>Retour à l'accueil</a>";
    
} catch (PDOException $e) {
    echo "❌ Erreur : " . $e->getMessage();
}
