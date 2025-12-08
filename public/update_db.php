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
    
    echo "Database update completed.";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
