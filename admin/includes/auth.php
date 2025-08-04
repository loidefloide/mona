<?php
// Configuration sécurité session
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1); // À commenter en développement local
ini_set('session.use_strict_mode', 1);

// Forcer HTTPS en production
if ($_SERVER['SERVER_NAME'] !== 'localhost' && (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off')) {
    header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
    exit();
}

session_start();

// Inclure la connexion à la base de données
require_once __DIR__ . '/../../traitement/connexion.php';

// Générer un token CSRF s'il n'existe pas
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Vérifier si l'utilisateur est connecté
function isLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && 
           $_SESSION['admin_logged_in'] === true &&
           isset($_SESSION['user_agent']) &&
           $_SESSION['user_agent'] === $_SERVER['HTTP_USER_AGENT'] &&
           isset($_SESSION['ip_address']) &&
           $_SESSION['ip_address'] === $_SERVER['REMOTE_ADDR'];
}

// Rediriger si non connecté
function checkAuth() {
    if (!isLoggedIn()) {
        $_SESSION['login_redirect'] = $_SERVER['REQUEST_URI'];
        header("Location: login.php");
        exit();
    }
}

// Traitement du formulaire de connexion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    // Vérification CSRF
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Erreur de sécurité CSRF");
    }

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    // Journalisation des tentatives
    error_log("Tentative de connexion admin: " . $username);
    
    // Vérification dans la base de données (version sécurisée)
    try {
        $stmt = $conn->prepare("SELECT id, password_hash FROM admin_users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password_hash'])) {
            // Authentification réussie
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $username;
            $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
            $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'];
            $_SESSION['last_activity'] = time();
            
            // Régénération de l'ID de session pour prévenir le fixation
            session_regenerate_id(true);
            
            // Redirection
            $redirect = $_SESSION['login_redirect'] ?? 'dashboard.php';
            unset($_SESSION['login_redirect']);
            header("Location: " . $redirect);
            exit();
        } else {
            // Échec d'authentification
            sleep(2); // Ralentir les attaques par force brute
            $error = "Identifiants incorrects";
        }
    } catch (PDOException $e) {
        error_log("Erreur de connexion DB: " . $e->getMessage());
        $error = "Erreur système, veuillez réessayer plus tard";
    }
}

// Fonction de déconnexion
function logout() {
    // Journalisation
    error_log("Administrateur déconnecté: " . ($_SESSION['admin_username'] ?? 'inconnu'));
    
    // Détruire complètement la session
    $_SESSION = array();
    
    // Supprimer le cookie de session
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    session_destroy();
    
    // Rediriger vers la page de login
    header("Location: login.php");
    exit();
}

// Vérification d'inactivité (30 minutes)
function checkSessionTimeout() {
    $timeout = 1800; // 30 minutes en secondes
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
        logout();
    }
    $_SESSION['last_activity'] = time();
}

// Vérifier le timeout de session pour les utilisateurs connectés
if (isLoggedIn()) {
    checkSessionTimeout();
}
?>