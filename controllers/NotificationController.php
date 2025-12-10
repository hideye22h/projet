<?php

class NotificationController
{
    private $notifModel;

    public function __construct()
    {
        $this->notifModel = new Notification();
    }

    // Affiche la liste des notifications
    public function index()
    {
        // On suppose que require_login() a été appelé par le routeur
        $user = $_SESSION['user'];

        // 1. Marquer comme lues dès l'affichage
        $this->notifModel->markAsRead($user['id']);

        // 2. Récupérer l'historique
        $notifications = $this->notifModel->getAllForUser($user['id']);

        $pageTitle = "Mes Notifications";
        $page = 'notifications'; // Pour activer le menu si besoin
        
        ob_start();
        require '../views/notifications/index.php';
        $content = ob_get_clean();
        require '../templates/layout.php';
    }

    // Marquer comme lu via AJAX
    public function markReadAjax()
    {
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user'])) {
            echo json_encode(['success' => false, 'message' => 'Non authentifié']);
            return;
        }

        $user = $_SESSION['user'];
        $success = $this->notifModel->markAsRead($user['id']);

        echo json_encode(['success' => $success]);
    }
}
