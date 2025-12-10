<?php
require_once __DIR__ . '/../config/config.php';

// Simple routeur basé sur le paramètre ?page=
$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        require_once __DIR__ . '/../views/home.php';
        break;
    case 'login':
        $controller = new AuthController();
        $controller->login();
        break;
    case 'logout':
        $controller = new AuthController();
        $controller->logout();
        break;
    case 'dashboard':
        require_login();
        $user = current_user();
        if ($user['role'] === 'admin') {
            (new AdminController())->dashboard();
        } elseif ($user['role'] === 'gestionnaire') {
            (new GestionnaireController())->dashboard();
        } else {
            (new ReclamantController())->dashboard();
        }
        break;
    case 'reclamations':
        require_login();
        $user = current_user();
        if ($user['role'] === 'gestionnaire' || $user['role'] === 'admin') {
            (new GestionnaireController())->reclamations();
        } else {
            http_response_code(403);
            echo 'Accès non autorisé';
        }
        break;
    case 'profil':
        require_login();
        (new ProfilController())->index();
        break;
    case 'reclamation_nouvelle':
        require_role(['reclamant']);
        (new ReclamantController())->create();
        break;
    case 'historique':
        require_role(['reclamant']);
        (new ReclamantController())->historique();
        break;
    case 'notifications':
        require_login();
        (new NotificationController())->index();
        break;
    case 'notifications_mark_read':
        require_login();
        (new NotificationController())->markReadAjax();
        break;
    case 'discussions':
        require_login();
        $user = current_user();
        if ($user['role'] === 'reclamant') {
            (new ReclamantController())->discussions();
        } elseif ($user['role'] === 'gestionnaire' || $user['role'] === 'admin') {
            (new GestionnaireController())->discussions();
        }
        break;
    case 'reclamation_detail':
        require_login();
        (new ReclamationController())->detail();
        break;
    case 'admin_users':
        require_role(['admin']);
        (new AdminController())->users();
        break;
    case 'admin_categories':
        require_role(['admin']);
        (new AdminController())->categories();
        break;
    default:
        http_response_code(404);
        echo 'Page introuvable';
}
