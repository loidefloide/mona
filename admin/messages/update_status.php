<?php
require __DIR__.'/../../traitement/connexion.php';

if (isset($_GET['id'], $_GET['status'])) {
    try {
        $stmt = $conn->prepare("UPDATE messages SET statut = ? WHERE id = ?");
        $stmt->execute([$_GET['status'], $_GET['id']]);
        echo "Statut mis à jour";
    } catch (PDOException $e) {
        http_response_code(500);
        echo "Erreur: " . $e->getMessage();
    }
} else {
    http_response_code(400);
    echo "Paramètres manquants";
}
?>