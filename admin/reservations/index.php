<?php 
include '../includes/auth.php';
checkAuth();
require_once __DIR__ . '../../../traitement/connexion.php';

$currentPage = 'reservations';
$pageTitle = 'Gestion des Réservations';

// Traitement suppression
if (isset($_GET['delete'])) {
    try {
        $stmt = $conn->prepare("DELETE FROM reservation WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        $_SESSION['success'] = "Réservation supprimée avec succès";
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        $_SESSION['error'] = "Erreur lors de la suppression : " . $e->getMessage();
        header('Location: index.php');
        exit;
    }
}

// Pagination
$page = $_GET['page'] ?? 1;
$limit = 10;
$offset = ($page - 1) * $limit;

try {
    $query = $conn->prepare("
        SELECT *, DATE_FORMAT(date_reservation, '%d/%m/%Y') AS date_fr,
               DATE_FORMAT(heure, '%H:%i') AS heure_fr
        FROM reservation 
        ORDER BY date_reservation DESC, heure DESC
        LIMIT :limit OFFSET :offset
    ");
    $query->bindParam(':limit', $limit, PDO::PARAM_INT);
    $query->bindParam(':offset', $offset, PDO::PARAM_INT);
    $query->execute();
    $reservations = $query->fetchAll(PDO::FETCH_ASSOC);

    $total = $conn->query("SELECT COUNT(*) FROM reservation")->fetchColumn();
} catch (PDOException $e) {
    die("Erreur base de données : " . $e->getMessage());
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
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> - Dashboard Administrateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --vert: #074028;
            --dore: #c29e5f;
            --dore-clair: #e8d9b5;
            --ivoire: #f1e5da;
            --blanc: #ffffff;
            --noir: #1a1a1a;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: var(--noir);
        }
        
        .sidebar { 
            min-height: 100vh; 
            position: fixed;
            width: 280px;
            background-color: var(--vert);
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        
        .main-content {
            margin-left: 280px;
            width: calc(100% - 280px);
            padding: 2rem;
            background-color: var(--blanc);
        }
        
        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header h4 {
            color: var(--dore);
            font-weight: 600;
            margin-bottom: 0;
        }
        
        .nav-link {
            color: var(--dore-clair);
            padding: 0.75rem 1.5rem;
            margin: 0.25rem 0;
            border-radius: 0;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .nav-link:hover, .nav-link.active {
            color: var(--blanc);
            background-color: rgba(194, 158, 95, 0.2);
            border-left: 3px solid var(--dore);
        }
        
        .nav-link i {
            margin-right: 10px;
            color: var(--dore);
        }
        
        .nav-link.active i {
            color: var(--dore-clair);
        }
        
        .logout-link {
            color: var(--dore-clair) !important;
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: 1rem;
        }
        
        .logout-link:hover {
            color: #ff6b6b !important;
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            overflow: hidden;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .card-header {
            background-color: var(--vert);
            color: var(--dore-clair);
            border-bottom: none;
            padding: 1rem 1.5rem;
        }
        
        .btn-primary {
            background-color: var(--vert);
            border-color: var(--vert);
        }
        
        .btn-primary:hover {
            background-color: #053020;
            border-color: #053020;
        }
        
        .btn-outline-primary {
            color: var(--vert);
            border-color: var(--vert);
        }
        
        .btn-outline-primary:hover {
            background-color: var(--vert);
            color: white;
        }
        
        .sidebar-collapse-btn {
            display: none;
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1050;
            background-color: var(--vert);
            color: var(--dore-clair);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                width: 100%;
            }
            
            .sidebar-collapse-btn {
                display: block;
            }
        }
        
        .reservation-row:hover { 
            background-color: #e9ecef; 
        }
    </style>
</head>
<body>
    <button class="sidebar-collapse-btn" id="sidebarToggle">
        <i class="bi bi-list"></i>
    </button>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="sidebar" id="sidebar">
                <div class="sidebar-header">
                    <h4><i class="bi bi-gem me-2"></i>Administrateur Monalisa</h4>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="../../admin/dashboard.php">
                            <i class="bi bi-speedometer2"></i>Tableau de bord
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">
                            <i class="bi bi-calendar-check"></i>Réservations
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../evenements/list.php">
                            <i class="bi bi-calendar-event"></i>Événements
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../messages/list.php">
                            <i class="bi bi-envelope"></i>Messages
                        </a>
                    </li>
                    <li class="nav-item mt-3">
                        <a class="nav-link logout-link" href="../logout.php" onclick="return confirm('Êtes-vous sûr de vouloir vous déconnecter ?');">
                            <i class="bi bi-box-arrow-right"></i>Déconnexion
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="main-content" id="mainContent">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Gestion des réservations</h2>
                    <div>
                        <span class="badge bg-primary">Total: <?= $total ?></span>
                    </div>
                </div>
                
                <!-- Messages d'alerte -->
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($_SESSION['error']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($_SESSION['success']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>
                
                <!-- Tableau des réservations -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Liste des réservations</h5>
                        <div class="dropdown">
                            <button class="btn btn-outline-light dropdown-toggle" type="button" id="exportDropdown" data-bs-toggle="dropdown">
                                <i class="bi bi-download me-1"></i> Exporter
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="export.php?format=csv">CSV</a></li>
                                <li><a class="dropdown-item" href="export.php?format=excel">Excel</a></li>
                                <li><a class="dropdown-item" href="export.php?format=pdf">PDF</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Nom et Prénoms</th>
                                        <th>Date</th>
                                        <th>Heure</th>
                                        <th>Téléphone</th>
                                        <th>Nb personnes</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($reservations)): ?>
                                        <tr><td colspan="7" class="text-center">Aucune réservation trouvée</td></tr>
                                    <?php else: ?>
                                    <?php foreach ($reservations as $reservation): ?>
                                    <tr class="reservation-row">
                                        <td><?= htmlspecialchars($reservation['nom_prenoms']) ?></td>
                                        <td><?= htmlspecialchars($reservation['date_fr']) ?></td>
                                        <td><?= htmlspecialchars($reservation['heure']) ?></td>
                                        <td><?= htmlspecialchars($reservation['telephone']) ?></td>
                                        <td><?= htmlspecialchars($reservation['nombre_personne']) ?></td>
                                        <td><?= getStatusBadge($reservation['statut'] ?? 'pending') ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-primary view-reservation" 
                                                    data-id="<?= $reservation['id'] ?>"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#reservationModal">
                                                <i class="bi bi-eye"></i> Voir
                                            </button>
                                            <a href="?delete=<?= $reservation['id'] ?>" class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Supprimer cette réservation définitivement ?')">
                                                <i class="bi bi-trash"></i> Suppr.
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <nav class="mt-4">
                            <ul class="pagination justify-content-center">
                                <?php for ($i = 1; $i <= ceil($total / $limit); $i++): ?>
                                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                </li>
                                <?php endfor; ?>
                            </ul>
                        </nav>
                    </div>
                </div>

                <!-- Modal pour afficher la réservation complète -->
                <div class="modal fade" id="reservationModal" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title">Détails de la réservation</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body" id="reservationContent">
                                <div class="text-center my-5">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Chargement...</span>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle sidebar sur mobile
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });

        // Gestion dynamique des réservations
        document.querySelectorAll('.view-reservation').forEach(btn => {
            btn.addEventListener('click', async function() {
                const reservationId = this.dataset.id;
                const modalContent = document.getElementById('reservationContent');
                
                // Afficher un loader
                modalContent.innerHTML = `
                    <div class="text-center my-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                    </div>
                `;
                
                try {
                    const response = await fetch(`get_reservation.php?id=${reservationId}`);
                    if (!response.ok) throw new Error('Erreur réseau');
                    
                    const data = await response.text();
                    modalContent.innerHTML = data;
                    
                } catch (error) {
                    modalContent.innerHTML = `
                        <div class="alert alert-danger">
                            Erreur lors du chargement de la réservation: ${error.message}
                        </div>
                    `;
                }
            });
        });
    </script>
</body>
</html>