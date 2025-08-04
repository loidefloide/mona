<?php 
require "connexion.php";

// Activer le rapport d'erreurs pour le débogage
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Récupération et filtrage des données
$nom = filter_input(INPUT_POST, "nom_prenoms", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$telephone = filter_input(INPUT_POST, "telephone", FILTER_SANITIZE_NUMBER_INT);
$date = $_POST["date"] ?? '';
$nb_personne = filter_input(INPUT_POST, "personnes", FILTER_SANITIZE_NUMBER_INT);
$heure = $_POST["heure"] ?? '';

// Validation avancée
$errors = [];

if (empty($nom)) {
    $errors[] = "Le nom est requis";
}

if (empty($telephone)) {
    $errors[] = "Le téléphone est requis";
} elseif (strlen($telephone) < 8) {
    $errors[] = "Numéro de téléphone invalide";
}

if (!strtotime($date)) {
    $errors[] = "Date invalide";
}

if (!preg_match("/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/", $heure)) {
    $errors[] = "Heure invalide (format HH:MM attendu)";
}

if ($nb_personne < 1) {
    $errors[] = "Nombre de personnes invalide";
}

if (empty($errors)) {
    try {
        $stmt = $conn->prepare("INSERT INTO reservation (nom_prenoms, telephone, date_reservation, heure, nombre_personne)
                                VALUES (:nom, :telephone, :date_reservation, :heure, :nombre)");
        
        $success = $stmt->execute([
            ':nom' => $nom,
            ':telephone' => $telephone,
            ':date_reservation' => $date,
            ':heure' => $heure,
            ':nombre' => $nb_personne
        ]);
        
        if ($success) {
            // Journalisation pour débogage
            file_put_contents('reservation_log.txt', date('Y-m-d H:i:s')." - Réservation réussie pour $nom\n", FILE_APPEND);
            
            // Redirection après succès
            header("Location: ../index4.php");
            exit();
        } else {
            throw new Exception("Échec de l'exécution de la requête");
        }
    } catch (PDOException $e) {
        // Journalisation de l'erreur
        file_put_contents('reservation_errors.log', date('Y-m-d H:i:s')." - Erreur: ".$e->getMessage()."\n", FILE_APPEND);
        
        // Redirection avec message d'erreur
        header("Location: ../reservation.php?error=db_error");
        exit();
    }
} else {
    // Redirection avec les erreurs
    $errorString = implode("|", $errors);
    header("Location: ../reservation.php?error=".urlencode($errorString));
    exit();
}