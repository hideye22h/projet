<?php
// Configuration globale de l'application ReclamApp

define('DB_HOST', 'localhost');
define('DB_NAME', 'projet');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// URL de base : on calcule dynamiquement à partir du script serveur
// Cela évite les chemins codés en dur comme '/projet_html/public/'
$scriptDir = '/';
if (isset($_SERVER['SCRIPT_NAME'])) {
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
}
define('BASE_URL', rtrim($scriptDir, '/') . '/');

// Dossier d'upload pour les pièces jointes (relatif au dossier public)
define('UPLOAD_DIR', __DIR__ . '/../uploads/');

session_start();

// Fonction d'autoload très simple pour models et controllers
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/../models/' . $class . '.php',
        __DIR__ . '/../controllers/' . $class . '.php',
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// Connexion PDO
function getPDO(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    }
    return $pdo;
}

// Helper redirection
function redirect(string $path): void
{
    header('Location: ' . BASE_URL . ltrim($path, '/'));
    exit;
}

// Vérifier si utilisateur connecté
function require_login(): void
{
    if (empty($_SESSION['user'])) {
        redirect('index.php');
    }
}

// Récupérer utilisateur courant
function current_user()
{
    return $_SESSION['user'] ?? null;
}

// Vérifier le rôle de l'utilisateur courant
function require_role(array $roles): void
{
    require_login();
    $user = current_user();
    if (!$user || !in_array($user['role'], $roles, true)) {
        redirect('index.php?page=dashboard');
    }
}


