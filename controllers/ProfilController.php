<?php

class ProfilController extends BaseController
{
    public function index(): void
    {
        $user = current_user();
        $userModel = new User();
        $message = null;
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['update_profile'])) {
                $nom = trim($_POST['nom'] ?? '');
                $email = trim($_POST['email'] ?? '');
                if ($nom && $email) {
                    $userModel->updateProfile($user['id'], $nom, $email);
                    $_SESSION['user']['nom'] = $nom;
                    $_SESSION['user']['email'] = $email;
                    $message = 'Profil mis à jour.';
                } else {
                    $error = 'Nom et email sont obligatoires.';
                }
            } elseif (isset($_POST['update_password'])) {
                $p1 = $_POST['password'] ?? '';
                $p2 = $_POST['password_confirm'] ?? '';
                if ($p1 && $p1 === $p2) {
                    $userModel->updatePassword($user['id'], hash('sha256', $p1));
                    $message = 'Mot de passe mis à jour.';
                } else {
                    $error = 'Les mots de passe ne correspondent pas.';
                }
            }
        }

        $user = $userModel->findById($user['id']);
        $this->render('profile/index', compact('user', 'message', 'error'));
    }
}


