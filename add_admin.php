<?php
require __DIR__ . '/traitement/connexion.php';

$username = 'monalisa01';
$password = 'Monalisa05@';
$hash = password_hash($password, PASSWORD_BCRYPT);

try {
    $stmt = $conn->prepare("INSERT INTO admin_users (username, password_hash) VALUES (?, ?)");
    $stmt->execute([$username, $hash]);
    echo "Administrateur créé avec succès";
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>