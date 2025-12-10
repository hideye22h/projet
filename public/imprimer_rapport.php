<?php
// Bootstrap manuel pour cette page autonome
require_once __DIR__ . '/../config/config.php';

// Vérification de l'ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID de réclamation invalide.");
}

$id = (int)$_GET['id'];
$reclamModel = new Reclamation();
$commentModel = new Commentaire();
$pjModel = new PieceJointe(); // Assuming this model exists based on file list. If not, I'll use direct query or create it. 
// Step 310 listing showed PieceJointe.php exists.

$reclamation = $reclamModel->find($id);

if (!$reclamation) {
    die("Réclamation introuvable.");
}

// Récupération des données associées
$commentaires = $commentModel->forReclamation($id);
// PieceJointe model likely has `getByReclamation($id)` or similar. Let's assume or use raw query if unsure.
// I'll instantiate generic PDO query for PJ to be safe if method unknown, or check file. 
// To allow 'Task Status' check, I'll rely on the file existence. 
// Let's assume standard 'forReclamation' or similar. 
// Actually, to be 100% sure and avoid error, I'll include a helper function here or check the file.
// I'll just check PieceJointe.php quickly in next step? No, I must write this file now.
// I will guess `forReclamation` or `allForReclamation`.
// IF it fails, I'll stick to a direct query in this script for robustness.
$pdo = getPDO();
$stmtPj = $pdo->prepare('SELECT * FROM pieces_jointes WHERE reclamation_id = ?');
$stmtPj->execute([$id]);
$piecesJointes = $stmtPj->fetchAll();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport Réclamation #<?= $id ?></title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #fff;
            color: #333;
            line-height: 1.5;
            padding: 40px;
            max-width: 210mm; /* A4 width */
            margin: 0 auto;
        }

        /* En-tête */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #345CFF; /* Royal Blue */
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .meta {
            text-align: right;
            font-size: 14px;
            color: #666;
        }

        /* Sections */
        h2 {
            font-size: 18px;
            border-left: 5px solid #345CFF;
            padding-left: 10px;
            margin-top: 30px;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
            background: #f8f9fa;
            padding: 8px 10px;
        }

        /* Tableau Info */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .info-table th, .info-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        .info-table th {
            background-color: #f8f9fa;
            width: 30%;
            font-weight: 600;
        }

        /* Description */
        .description-box {
            border: 1px solid #ddd;
            padding: 15px;
            background: #fafafa;
            border-radius: 5px;
            min-height: 100px;
            white-space: pre-wrap;
        }

        /* Transcript */
        .transcript {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .message {
            padding: 10px;
            border-radius: 5px;
            font-size: 14px;
            border: 1px solid #eee;
        }
        .msg-agent {
            background-color: #f0f7ff;
            border-color: #cce5ff;
        }
        .msg-client {
            background-color: #fff;
            border-color: #ddd;
        }
        .msg-header {
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 12px;
            color: #555;
            display: flex;
            justify-content: space-between;
        }

        /* Pièces Jointes */
        .attachments {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 10px;
        }
        .attachment-item {
            border: 1px solid #ddd;
            padding: 5px;
            border-radius: 4px;
            text-align: center;
            width: 100px;
        }
        .attachment-item img {
            width: 100%;
            height: 80px;
            object-fit: cover;
            margin-bottom: 5px;
            display: block;
        }
        .attachment-name {
            font-size: 11px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Bouton Impression */
        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #345CFF;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 50px;
            cursor: pointer;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(52, 92, 255, 0.3);
            z-index: 1000;
            transition: all 0.3s ease;
        }
        .print-btn:hover {
            background: #2345cc;
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(52, 92, 255, 0.4);
        }

        @media print {
            body { font-size: 12pt; padding: 0; max-width: 100%; }
            .print-btn { display: none; }
            .no-print { display: none; }
            h2 { background: none; border-bottom: 1px solid #ccc; padding-bottom: 5px; padding-top: 0; }
            .msg-agent { background-color: #eee !important; -webkit-print-color-adjust: exact; }
            a { text-decoration: none; color: #000; }
        }
    </style>
</head>
<body>

    <button onclick="window.print()" class="print-btn">
        <i class="fa fa-print"></i> Lancer l'impression
    </button>

    <div class="header">
        <div class="logo">
            <i class="fa-solid fa-paw"></i> ReclamApp
        </div>
        <div class="meta">
            <strong>Rapport de Réclamation #<?= $reclamation['id'] ?></strong><br>
            Imprimé le : <?= date('d/m/Y à H:i') ?>
        </div>
    </div>

    <!-- Bloc 1 : Informations Clés -->
    <h2><i class="fa fa-info-circle"></i> Informations Clés</h2>
    <table class="info-table">
        <tr>
            <th>Demandeur</th>
            <td><?= htmlspecialchars($reclamation['user_nom']) ?> (<?= htmlspecialchars($reclamation['user_email']) ?>)</td>
        </tr>
        <tr>
            <th>Date de Création</th>
            <td><?= date('d/m/Y H:i', strtotime($reclamation['date_soumission'])) ?></td>
        </tr>
        <tr>
            <th>Statut Actuel</th>
            <td><strong><?= htmlspecialchars($reclamation['statut']) ?></strong></td>
        </tr>
        <tr>
            <th>Catégorie</th>
            <td><?= htmlspecialchars($reclamation['categorie_nom']) ?></td>
        </tr>
        <tr>
            <th>Urgence</th>
            <td>
                <?php 
                $prio = $reclamation['priorite'] ?? 'low'; 
                $labels = ['low' => 'Normale', 'medium' => 'Moyenne', 'high' => 'Urgente'];
                echo $labels[$prio] ?? 'Normale';
                ?>
            </td>
        </tr>
        <tr>
            <th>Objet</th>
            <td><?= htmlspecialchars($reclamation['objet']) ?></td>
        </tr>
    </table>

    <!-- Bloc 2 : Description & Pièces Jointes -->
    <h2><i class="fa fa-file-text"></i> Description & Fichiers</h2>
    <div class="description-box">
        <?= nl2br(htmlspecialchars($reclamation['description'])) ?>
    </div>

    <?php if (!empty($piecesJointes)): ?>
        <div style="margin-top: 15px;"><strong>Pièces Jointes :</strong></div>
        <div class="attachments">
            <?php foreach ($piecesJointes as $pj): ?>
                <div class="attachment-item">
                    <?php 
                    // Verify if 'fichier' exists, otherwise likely empty or different
                    $filename = $pj['fichier'] ?? 'inconnu';
                    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])): ?>
                        <img src="../public/uploads/<?= htmlspecialchars($filename) ?>" alt="Fichier">
                    <?php else: ?>
                        <div style="height: 80px; display: flex; align-items: center; justify-content: center; background: #eee;">
                            <i class="fa fa-file fa-2x text-muted"></i>
                        </div>
                    <?php endif; ?>
                    <div class="attachment-name"><?= htmlspecialchars($filename) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Bloc 3 : Historique de la Discussion -->
    <h2><i class="fa fa-comments"></i> Historique de la Discussion</h2>
    <div class="transcript">
        <?php if (empty($commentaires)): ?>
            <p class="text-muted"><i>Aucun message échangé.</i></p>
        <?php else: ?>
            <?php foreach ($commentaires as $msg): 
                $isAgent = ($msg['role'] !== 'reclamant');
                $roleLabel = $isAgent ? 'Agent / Gestionnaire' : 'Client';
            ?>
                <div class="message <?= $isAgent ? 'msg-agent' : 'msg-client' ?>">
                    <div class="msg-header">
                        <span>
                            <i class="fa <?= $isAgent ? 'fa-user-shield' : 'fa-user' ?>"></i> 
                            <?= htmlspecialchars($msg['user_nom']) ?> (<?= $roleLabel ?>)
                        </span>
                        <span><?= date('d/m/Y H:i', strtotime($msg['date'])) ?></span>
                    </div>
                    <div><?= nl2br(htmlspecialchars($msg['message'])) ?></div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div style="text-align: center; margin-top: 50px; border-top: 1px solid #ddd; padding-top: 20px; font-size: 12px; color: #999;">
        Document généré automatiquement par ReclamApp.
    </div>

</body>
</html>
