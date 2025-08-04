<?php
// Fichier : admin/logout.php
define('PLANNINGPRO', true);
require_once 'includes/auth.php';

// Détruire complètement la session
session_unset();    // Supprime toutes les variables de session
session_destroy();  // Détruit la session
session_write_close(); // Fermeture propre de la session

// Supprimer le cookie de session
setcookie(session_name(), '', 0, '/');

// Rediriger vers la page de connexion avec un message
header("Location: login.php");
exit();
?>