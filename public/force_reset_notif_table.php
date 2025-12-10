<?php
// Script to FORCE DROP and RECREATE notifications table
require_once '../config/config.php';

try {
    $pdo = getPDO();
    echo "<h1>Réinitialisation forcée de la table 'notifications'</h1>";

    // 1. Force Drop
    echo "Tentative de suppression (DROP)...<br>";
    $pdo->exec("DROP TABLE IF EXISTS notifications");
    echo "<span style='color:green'>Table supprimée (si elle existait).</span><br><br>";

    // 2. Recreate
    echo "Tentative de création (CREATE)...<br>";
    $sql = "CREATE TABLE notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        destinataire_id INT NOT NULL,
        type VARCHAR(50) NOT NULL,
        reference_id INT NOT NULL,
        message TEXT NOT NULL,
        lu TINYINT(1) DEFAULT 0,
        date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (destinataire_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($sql);
    echo "<span style='color:green'>Table 'notifications' créée avec succès !</span><br>";

    // 3. Verify
    echo "<br>Vérification...<br>";
    $stmt = $pdo->query("SHOW TABLES LIKE 'notifications'");
    if ($stmt->fetch()) {
        echo "<strong>Succès : La table est bien visible par PHP/MySQL.</strong>";
    } else {
        echo "<span style='color:red'>Erreur : La table a été créée mais reste invisible. Vérifiez les permissions DB.</span>";
    }

} catch (PDOException $e) {
    echo "<h3 style='color:red'>Erreur SQL : " . $e->getMessage() . "</h3>";
}
