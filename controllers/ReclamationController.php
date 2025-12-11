<?php

class ReclamationController extends BaseController
{
    public function detail(): void
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            redirect('index.php?page=dashboard');
        }

        $reclamModel = new Reclamation();
        $commentModel = new Commentaire();
        $pieceModel = new PieceJointe();

        $reclamation = $reclamModel->find($id);
        if (!$reclamation) {
            redirect('index.php?page=dashboard');
        }

        $user = current_user();
        // Si réclamant : ne peut voir que ses propres réclamations
        if ($user && $user['role'] === 'reclamant' && (int)$reclamation['user_id'] !== (int)$user['id']) {
            redirect('index.php?page=dashboard');
        }

        // Si gestionnaire ou admin, marquer comme vue
        if ($user && in_array($user['role'], ['gestionnaire', 'admin'], true)) {
            $reclamModel->markAsSeen($id);
        }

        // Gestion des actions : commentaire, changement de statut
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['message']) && $_POST['message'] !== '') {
                $commentModel->create($id, $user['id'], $_POST['message']);
                
                // Notification Logic
                $notifModel = new Notification();
                // Si c'est l'auteur de la réclamation qui écrit -> Notifier les admins/gestionnaires
                // Si c'est l'auteur de la réclamation qui écrit -> Notifier les gestionnaires (Admins exclus sur demande)
                if ((int)$user['id'] === (int)$reclamation['user_id']) {
                    $userModel = new User();
                    // $admins = $userModel->findByRole('admin'); // Removed: Admin notified only on creation
                    $gests = $userModel->findByRole('gestionnaire');
                    $recipients = $gests; // Notification sends only to Managers
                    foreach ($recipients as $recipient) {
                        $notifModel->create($recipient['id'], 'nouveau_message', $id, "Nouveau message sur réclamation #$id");
                    }
                } 
                // Si c'est un admin/gestionnaire qui écrit -> Notifier le demandeur
                else {
                    $notifModel->create($reclamation['user_id'], 'nouveau_message', $id, "Nouveau message sur votre réclamation #$id");
                }

            if (isset($_POST['statut']) && in_array(
                $_POST['statut'],
                ['En attente', 'En cours', 'Acceptée', 'Fermée'],
                true
            )) {
                $reclamModel->updateStatut($id, $_POST['statut']);
                }
            }

            redirect('index.php?page=reclamation_detail&id=' . $id);
        }

        $commentaires = $commentModel->forReclamation($id);
        $pieces = $pieceModel->forReclamation($id);

        $this->render('reclamations/detail', compact('reclamation', 'commentaires', 'pieces', 'user'));
    }
}


