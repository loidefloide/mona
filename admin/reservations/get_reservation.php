<?php
require __DIR__ . '/../../traitement/connexion.php';
include '../includes/auth.php';
checkAuth();

header('Content-Type: text/html; charset=utf-8');

if (!isset($_GET['id'])) {
    die("ID manquant");
}

try {
    $stmt = $conn->prepare("
        SELECT *, 
               DATE_FORMAT(date_reservation, '%d/%m/%Y') as date_fr,
               DATE_FORMAT(heure, '%H:%i') as heure_fr
        FROM reservation 
        WHERE id = ?
    ");
    $stmt->execute([$_GET['id']]);
    $reservation = $stmt->fetch();

    if (!$reservation) {
        die("Réservation non trouvée");
    }

    function getStatusBadge($status) {
        $classes = [
            'pending' => 'bg-warning',
            'confirmed' => 'bg-success',
            'cancelled' => 'bg-danger'
        ];
        return '<span class="badge ' . ($classes[$status] ?? 'bg-secondary') . '">' . ucfirst($status) . '</span>';
    }
    ?>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-person me-2"></i>Informations Client</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><strong>Nom complet:</strong></span>
                                <span><?= htmlspecialchars($reservation['nom_prenoms']) ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><strong>Téléphone:</strong></span>
                                <span><?= htmlspecialchars($reservation['telephone']) ?></span>
                            </li>
                            <?php if (!empty($reservation['email'])): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><strong>Email:</strong></span>
                                <span><?= htmlspecialchars($reservation['email']) ?></span>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Détails Réservation</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><strong>Date:</strong></span>
                                <span><?= $reservation['date_fr'] ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><strong>Heure:</strong></span>
                                <span><?= $reservation['heure_fr'] ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><strong>Nombre de personnes:</strong></span>
                                <span><?= $reservation['nombre_personne'] ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><strong>Statut:</strong></span>
                                <span><?= getStatusBadge($reservation['statut'] ?? 'pending') ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <?php if (!empty($reservation['commentaire'])): ?>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-chat-left-text me-2"></i>Commentaire</h5>
                    </div>
                    <div class="card-body">
                        <div class="border p-3 bg-light rounded">
                            <?= nl2br(htmlspecialchars($reservation['commentaire'])) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="row mt-4">
            <div class="col-12">
                <div class="d-flex justify-content-end">
                    <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i> Fermer
                    </button>
                 
                    <a href="?delete=<?= $reservation['id'] ?>" class="btn btn-danger" 
                       onclick="return confirm('Supprimer cette réservation définitivement ?')">
                        <i class="bi bi-trash me-1"></i> Supprimer
                    </a>
                </div>
            </div>
        </div>
    </div>

<?php } catch (PDOException $e) {
    die("Erreur base de données: " . $e->getMessage());
}
?>