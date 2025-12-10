<?php
// Script to add 'is_seen' column to reclamations table
// Place this in public/update_db.php and run it once

require_once '../config/config.php'; // Adjust path if needed

try {
    $pdo = getPDO();
    
    // Check if column exists
    $stmt = $pdo->query("SHOW COLUMNS FROM reclamations LIKE 'is_seen'");
    if ($stmt->fetch()) {
        echo "Column 'is_seen' already exists.<br>";
    } else {
        $sql = "ALTER TABLE reclamations ADD COLUMN is_seen TINYINT(1) DEFAULT 0";
        $pdo->exec($sql);
        echo "Column 'is_seen' added successfully.<br>";
        
        // Mark existing statuses as seen if they are not 'En attente' ?
        // Or specific logic? For now, let's leave default 0 (unseen) for everything or mark old as seen.
        // Let's mark ALL existing as seen so only NEW ones trigger notification?
        // User said: "affiche selement le nombre de neveau reclamation pas vue"
        // If we don't mark existing as seen, the count might be huge.
        // Let's mark all existing records as seen (1) so we start fresh.
        
        $pdo->exec("UPDATE reclamations SET is_seen = 1");
        echo "All existing reclamations marked as seen (is_seen = 1).<br>";
    }

    // Check if column 'priorite' exists
    $stmt = $pdo->query("SHOW COLUMNS FROM reclamations LIKE 'priorite'");
    if ($stmt->fetch()) {
        echo "Column 'priorite' already exists.<br>";
    } else {
        $sql = "ALTER TABLE reclamations ADD COLUMN priorite VARCHAR(20) DEFAULT 'low'";
        $pdo->exec($sql);
        echo "Column 'priorite' added successfully.<br>";
    }
    
    // Create 'notifications' table logic
    $stmt = $pdo->query("SHOW TABLES LIKE 'notifications'");
    if ($stmt->fetch()) {
        // Table exists, check for column 'destinataire_id' to verify schema
        $stmtCol = $pdo->query("SHOW COLUMNS FROM notifications LIKE 'destinataire_id'");
        if (!$stmtCol->fetch()) {
            // Table exists but is invalid (old schema). DROP and RECREATE.
            $pdo->exec("DROP TABLE notifications");
            echo "Old/Invalid 'notifications' table dropped.<br>";
            
            // Recreate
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
            echo "Table 'notifications' recreated successfully.<br>";
        } else {
             echo "Table 'notifications' already exists and seems correct.<br>";
        }
    } else {
        // Create fresh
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
        echo "Table 'notifications' created successfully.<br>";
    }

    echo "Database update completed.";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
