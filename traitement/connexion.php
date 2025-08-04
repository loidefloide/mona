<?php
setlocale(LC_TIME, [
    'fr_FR.utf8', 
    'fr_FR', 
    'fr.utf8', 
    'fr', 
    'French_France.1252'
]);
// traitement/connexion.php
$host = 'localhost';
$dbname = 'bd_monalisa';
$username = 'root';
$password = '';

// Création explicite de la variable globale $conn
global $conn;

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
    
    // Test de connexion immédiat
    $conn->query("SELECT 1");
} catch (PDOException $e) {
    die("ERREUR CONNEXION BD: " . $e->getMessage());
}
?>