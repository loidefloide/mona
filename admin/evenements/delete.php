<?php
require __DIR__ . '/../../traitement/connexion.php';
include '../includes/auth.php';
checkAuth();

if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit();
}

$id = $_GET['id'];

try {
    // Récupérer l'image avant suppression
    $stmt = $conn->prepare("SELECT illustration FROM evenements WHERE id = ?");
    $stmt->execute([$id]);
    $event = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Supprimer l'événement
    $stmt = $conn->prepare("DELETE FROM evenements WHERE id = ?");
    $stmt->execute([$id]);
    
    // Supprimer l'image associée
    if (!empty($event['illustration'])) {
        $targetDir = __DIR__ . "/../../uploads/evenements/";
        @unlink($targetDir . $event['illustration']);
    }
    
    header("Location: list.php");
    exit();
} catch (PDOException $e) {
    die("Erreur de suppression : " . $e->getMessage());
}