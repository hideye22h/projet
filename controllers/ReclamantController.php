<?php

class ReclamantController extends BaseController
{
    public function dashboard(): void
    {
        $user = current_user();
        $reclamModel = new Reclamation();
        $reclamations = $reclamModel->forUser($user['id']);
        $stats = $reclamModel->getUserStats($user['id']);
        $this->render('dashboard/reclamant', compact('reclamations', 'stats'));
    }

    public function create(): void
    {
        $user = current_user();
        $catModel = new Categorie();
        $categories = $catModel->all();
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $objet = trim($_POST['objet'] ?? '');
            $categorie_id = (int)($_POST['categorie_id'] ?? 0);
            $description = trim($_POST['description'] ?? '');

            if ($objet === '') {
                $errors[] = 'L\'objet est obligatoire.';
            }
            if ($categorie_id <= 0) {
                $errors[] = 'La catégorie est obligatoire.';
            }
            if ($description === '') {
                $errors[] = 'La description est obligatoire.';
            }

            if (empty($errors)) {
                $reclamModel = new Reclamation();
                $pieceModel = new PieceJointe();
                $id = $reclamModel->create([
                    'user_id' => $user['id'],
                    'categorie_id' => $categorie_id,
                    'objet' => $objet,
                    'description' => $description,
                    'priorite' => $_POST['priorite'] ?? 'low',
                ]);

                // Upload de pièces jointes multiples
                if (!empty($_FILES['pieces']['name'][0])) {
                    foreach ($_FILES['pieces']['name'] as $idx => $name) {
                        $tmp = $_FILES['pieces']['tmp_name'][$idx];
                        $error = $_FILES['pieces']['error'][$idx];
                        if ($error === UPLOAD_ERR_OK) {
                            $ext = pathinfo($name, PATHINFO_EXTENSION);
                            $safeName = 'reclam_' . $id . '_' . time() . '_' . $idx . '.' . $ext;
                            if (!is_dir(UPLOAD_DIR)) {
                                mkdir(UPLOAD_DIR, 0777, true);
                            }
                            move_uploaded_file($tmp, UPLOAD_DIR . $safeName);
                            $pieceModel->create($id, $safeName);
                        }
                    }
                }

                // Notifications aux admins et gestionnaires
                $notifModel = new Notification();
                $userModel = new User();
                $admins = $userModel->findByRole('admin');
                $gests = $userModel->findByRole('gestionnaire');
                $recipients = array_merge($admins, $gests);
                
                foreach ($recipients as $recipient) {
                    $notifModel->create(
                        $recipient['id'],
                        'nouvelle_reclamation',
                        $id,
                        "Nouvelle réclamation #$id de " . $user['nom']
                    );
                }

                redirect('index.php?page=dashboard');
            }
        }

        $this->render('reclamations/create', compact('categories', 'errors'));
    }
    public function historique(): void
    {
        $user = current_user();
        $reclamModel = new Reclamation();
        $reclamations = $reclamModel->forUser($user['id']);
        $this->render('reclamations/historique', compact('reclamations'));
    }
    public function discussions(): void
    {
        $user = current_user();
        $reclamModel = new Reclamation();
        // forUser orders by date DESC, so the first one is the latest
        $reclamations = $reclamModel->forUser($user['id']);

        if (!empty($reclamations)) {
            // Redirect to the latest reclamation's detail
            $latestId = $reclamations[0]['id'];
            redirect('index.php?page=reclamation_detail&id=' . $latestId);
        } else {
            // No reclamations, go to history (or create)
            redirect('index.php?page=historique');
        }
    }
}
