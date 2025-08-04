<?php
// 1. Headers et sécurité
header('Content-Type: application/json');
require_once __DIR__.'/../traitement/connexion.php';
require_once __DIR__.'/../includes/auth.php';

// 2. Vérifier l'authentification
checkAuth();

try {
    // 3. Récupérer les statistiques
    $stats = [];
    
    // Réservations du mois
    $query = $pdo->prepare("SELECT COUNT(*) as count FROM reservation 
                           WHERE MONTH(date) = MONTH(CURRENT_DATE())");
    $query->execute();
    $stats['reservations'] = $query->fetchColumn();
    
    // Messages non lus
    $query = $pdo->prepare("SELECT COUNT(*) as count FROM messages 
                           WHERE read_status = 0");
    $query->execute();
    $stats['unread_messages'] = $query->fetchColumn();
    
    // 4. Retourner le JSON
    echo json_encode([
        'success' => true,
        'data' => $stats,
        'updated_at' => date('Y-m-d H:i:s')
    ]);
    
} catch (PDOException $e) {
    // 5. Gestion des erreurs
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Database error',
        'message' => $e->getMessage()
    ]);
}