<?php

class AuthController extends BaseController
{
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user && (hash('sha256', $password) === $user['mot_de_passe'])) {
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'nom' => $user['nom'],
                    'email' => $user['email'],
                    'role' => $user['role'],
                    'created_at' => $user['created_at'],
                ];
                redirect('index.php?page=dashboard');
            } else {
                $error = "Identifiants incorrects.";
                $this->render('auth/login', compact('error'));
                return;
            }
        } else {
            if (current_user()) {
                redirect('index.php?page=dashboard');
            }
            $this->render('auth/login');
        }
    }

    public function logout(): void
    {
        session_destroy();
        redirect('index.php?page=login');
    }
}
