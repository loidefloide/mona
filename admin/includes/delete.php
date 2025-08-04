<?php
define('PLANNINGPRO', true);
require_once 'auth.php';
checkAuth();

// Vérification des paramètres
if (!isset($_GET['id']) || !isset($_GET['table'])) {
    $_SESSION['error_message'] = "Paramètres manquants pour la suppression";
    header("Location: list.php");
    exit();
}

$id = (int)$_GET['id'];
$table = $_GET['table'];

// Liste blanche des tables autorisées
$allowedTables = ['reservation', 'employees', 'services'];
if (!in_array($table, $allowedTables)) {
    $_SESSION['error_message'] = "Table non autorisée";
    header("Location: list.php");
    exit();
}

try {
    // Préparation de la requête avec le nom de table dynamique (vérifié)
    $stmt = $conn->prepare("DELETE FROM $table WHERE id = ?");
    $stmt->execute([$id]);
    
    if ($stmt->rowCount() > 0) {
        $_SESSION['success_message'] = "Suppression effectuée avec succès";
    } else {
        $_SESSION['warning_message'] = "Aucun enregistrement trouvé avec cet ID";
    }
} catch (PDOException $e) {
    error_log("Erreur de suppression: " . $e->getMessage());
    $_SESSION['error_message'] = "Erreur lors de la suppression";
}

header("Location: index.php");
exit();
?>