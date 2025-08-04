<?php
require __DIR__.'/connexion.php'; // Ajustez selon votre structure

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $telephone = htmlspecialchars($_POST['telephone'] ?? '');
    $message = htmlspecialchars($_POST['message']);

    try {
        $stmt = $conn->prepare("
            INSERT INTO messages (nom, email, telephone, message, date_creation, statut) 
            VALUES (:nom, :email, :telephone, :message, NOW(), 'non_lu')
        ");
        
        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':telephone', $telephone);
        $stmt->bindParam(':message', $message);
        
        if ($stmt->execute()) {
            header('Location: ../index4.php'); // Ajustez le chemin
            exit;
        }
    } catch (PDOException $e) {
        die("Erreur: " . $e->getMessage());
    }
}