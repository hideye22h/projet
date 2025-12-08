<?php

class AdminController extends BaseController
{
    public function dashboard(): void
    {
        $reclamModel = new Reclamation();
        $stats = $reclamModel->stats();
        $this->render('dashboard/admin', compact('stats'));
    }

    public function users(): void
    {
        $userModel = new User();
        $message = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['delete_id'])) {
                $userModel->delete((int)$_POST['delete_id']);
                $message = 'Utilisateur supprimé.';
            } else {
                $nom = trim($_POST['nom'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $role = $_POST['role'] ?? 'reclamant';
                $password = $_POST['password'] ?? '';
                if ($nom && $email && $password) {
                    $userModel->create([
                        'nom' => $nom,
                        'email' => $email,
                        'role' => $role,
                        'mot_de_passe' => hash('sha256', $password),
                    ]);
                    $message = 'Utilisateur créé.';
                } else {
                    $message = 'Tous les champs sont obligatoires pour la création.';
                }
            }
        }

        $users = $userModel->all();
        $this->render('admin/users', compact('users', 'message'));
    }

    public function categories(): void
    {
        $catModel = new Categorie();
        $message = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['delete_id'])) {
                $catModel->delete((int)$_POST['delete_id']);
                $message = 'Catégorie supprimée.';
            } else {
                $nom = trim($_POST['nom'] ?? '');
                if ($nom) {
                    $catModel->create($nom);
                    $message = 'Catégorie créée.';
                }
            }
        }

        $categories = $catModel->all();
        $this->render('admin/categories', compact('categories', 'message'));
    }
}


