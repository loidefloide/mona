<?php
require __DIR__.'/../../traitement/connexion.php';

header('Content-Type: text/html; charset=utf-8');

if (isset($_GET['id'])) {
    try {
        $stmt = $conn->prepare("
            SELECT m.*, DATE_FORMAT(m.date_creation, '%d/%m/%Y à %H:%i') AS date_fr 
            FROM messages m 
            WHERE m.id = ?
        ");
        $stmt->execute([$_GET['id']]);
        $message = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($message) {
            echo nl2br(htmlspecialchars($message['message']));
        } else {
            echo "Message non trouvé";
        }
    } catch (PDOException $e) {
        echo "Erreur: " . $e->getMessage();
    }
} else {
    echo "ID manquant";
}
?>