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

            } elseif (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['avatar'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                
                if (in_array($ext, $allowed)) {
                    $newName = 'user_' . $user['id'] . '_' . time() . '.' . $ext;
                    $uploadDir = __DIR__ . '/../public/uploads/avatars/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }
                    if (move_uploaded_file($file['tmp_name'], $uploadDir . $newName)) {
                        $userModel->updateAvatar($user['id'], $newName);
                        $_SESSION['user']['avatar'] = $newName; // Mise à jour session pour affichage immédiat
                        $message = 'Photo de profil mise à jour.';
                    } else {
                        $error = 'Erreur lors de l\'upload de l\'image.';
                    }
                } else {
                    $error = 'Format invalide. Utilisez JPG, PNG ou GIF.';
                }
            }
        }

        $user = $userModel->findById($user['id']);
        $this->render('profile/index', compact('user', 'message', 'error'));
    }
}


