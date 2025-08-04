<?php
require __DIR__ . '/../../traitement/connexion.php';
include '../includes/auth.php';
checkAuth();

// Récupération des événements
try {
    $query = $conn->query("SELECT * FROM evenements ORDER BY date_evenement DESC");
    $evenements = $query->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de base de données : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Événements - Dashboard Administrateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.2.96/css/materialdesignicons.min.css" rel="stylesheet">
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
        
        .table th {
            background-color: var(--vert);
            color: var(--dore-clair);
            border-top: none;
        }
        
        .badge {
            padding: 0.5em 0.75em;
            font-weight: 600;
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
        
        .action-btns .btn {
            padding: 0.375rem 0.75rem;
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
                    <h4><i class="bi bi-gem me-2"></i>LuxeAdmin</h4>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="../../admin/dashboard.php">
                            <i class="bi bi-speedometer2"></i>Tableau de bord
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../../admin/reservations/index.php">
                            <i class="bi bi-calendar-check"></i>Réservations
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="list.php">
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
                    <h2 class="mb-0"><i class="bi bi-calendar-event me-2"></i>Gestion des Événements</h2>
                    <a href="add.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>Ajouter un événement
                    </a>
                </div>
                
                <!-- Tableau des événements -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Liste des événements</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Titre</th>
                                        <th>Date</th>
                                        <th>Lieu</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($evenements as $event): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($event['titre']) ?></td>
                                        <td><?= date('d/m/Y', strtotime($event['date_evenement'])) ?></td>
                                        <td><?= htmlspecialchars($event['lieu'] ?? 'N/C') ?></td>
                                        <td>
                                            <span class="badge bg-<?= $event['statut'] === 'actif' ? 'success' : 'secondary' ?>">
                                                <?= ucfirst($event['statut']) ?>
                                            </span>
                                        </td>
                                        <td class="action-btns">
                                            <a href="edit.php?id=<?= $event['id'] ?>" class="btn btn-sm btn-outline-primary me-1" title="Modifier">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="delete.php?id=<?= $event['id'] ?>" class="btn btn-sm btn-outline-danger" 
                                               title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet événement ?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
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
    </script>
</body>
</html>