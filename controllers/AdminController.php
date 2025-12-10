<?php

class AdminController extends BaseController
{
    public function dashboard(): void
    {
        $reclamModel = new Reclamation();
        $userModel = new User();
        $catModel = new Categorie();
        
        $stats = $reclamModel->stats();
        $userStats = $userModel->statsForDashboard();
        $totalCategories = $catModel->count();
        $statusDist = $reclamModel->getStatusDistribution();

        $this->render('dashboard/admin', compact('stats', 'userStats', 'totalCategories', 'statusDist'));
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
                // Create or Update
                $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
                $nom = trim($_POST['nom'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $role = $_POST['role'] ?? 'reclamant';
                $password = $_POST['password'] ?? '';
                
                if ($nom && $email) {
                    $hash = $password ? hash('sha256', $password) : null;
                    
                    if ($id) {
                        // Update
                        $data = ['nom' => $nom, 'email' => $email, 'role' => $role];
                        if ($hash) $data['mot_de_passe'] = $hash;
                        $userModel->update($id, $data);
                        $message = 'Utilisateur modifié.';
                    } else {
                        // Create
                        if ($password) {
                            $userModel->create([
                                'nom' => $nom,
                                'email' => $email,
                                'role' => $role,
                                'mot_de_passe' => $hash,
                            ]);
                            $message = 'Utilisateur créé.';
                        } else {
                            $message = 'Mot de passe requis pour la création.';
                        }
                    }
                } else {
                    $message = 'Nom et Email obligatoires.';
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


