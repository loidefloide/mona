<?php 
include 'includes/auth.php';
checkAuth();

require __DIR__ . '/../traitement/connexion.php';

if (!isset($conn)) {
    die("La connexion PDO n'a pas été initialisée");
}

// Récupération des statistiques
$stats = [];
try {
    // Compter les réservations
    $query = $conn->query("SELECT COUNT(*) as count FROM reservation");
    $stats['reservations'] = $query->fetchColumn();
    
    // Compter les messages
    $query = $conn->query("SELECT COUNT(*) as count FROM messages");
    $stats['messages'] = $query->fetchColumn();
    
    // Compter les événements
    $query = $conn->query("SELECT COUNT(*) as count FROM evenements");
    $stats['evenements'] = $query->fetchColumn();
    
    // Dernières réservations (5 max)
    $orderField = getOrderField($conn, 'reservation', ['date_reservation', 'date_creation', 'date']);
    $query = $conn->query("SELECT * FROM reservation ORDER BY $orderField DESC LIMIT 5");
    $lastReservations = $query->fetchAll(PDO::FETCH_ASSOC);
    
    // Derniers messages (5 max)
    $orderField = getOrderField($conn, 'messages', ['date', 'date_creation', 'date_message']);
    $query = $conn->query("SELECT * FROM messages ORDER BY $orderField DESC LIMIT 5");
    $lastMessages = $query->fetchAll(PDO::FETCH_ASSOC);
    
    // Derniers événements (5 max)
    $orderField = getOrderField($conn, 'evenements', ['date_evenement', 'date_creation', 'date']);
    $query = $conn->query("SELECT * FROM evenements ORDER BY $orderField DESC LIMIT 5");
    $lastEvents = $query->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    die("Erreur de base de données : " . $e->getMessage());
}

function getOrderField($conn, $table, $preferredFields) {
    foreach ($preferredFields as $field) {
        $stmt = $conn->query("SHOW COLUMNS FROM $table LIKE '$field'");
        if ($stmt->rowCount() > 0) {
            return $field;
        }
    }
    return 'id';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.2.96/css/materialdesignicons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        
        .stat-card {
            border-left: 4px solid var(--dore);
            color: var(--vert);
        }
        
        .stat-card .bi {
            font-size: 2rem;
            color: var(--dore);
        }
        
        .stat-card h2 {
            font-weight: 700;
            color: var(--vert);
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
        
        .chart-container {
            position: relative;
            height: 300px;
        }
        
        .welcome-card {
            background: linear-gradient(135deg, var(--vert) 0%, #0a5035 100%);
            color: white;
            border-radius: 10px;
            overflow: hidden;
        }
        
        .welcome-card h2 {
            font-weight: 700;
        }
        
        .welcome-card p {
            opacity: 0.9;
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
                        <a class="nav-link text-white active" href="dashboard.php">
                            <i class="bi bi-speedometer2"></i>Tableau de bord
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="reservations/index.php">
                            <i class="bi bi-calendar-check"></i>Réservations
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="../admin/evenements/list.php">
                            <i class="bi bi-calendar-event"></i>Événements
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="messages/list.php">
                            <i class="bi bi-envelope"></i>Messages
                        </a>
                    </li>
                    <li class="nav-item mt-3">
                        <a class="nav-link logout-link" href="logout.php" onclick="return confirm('Êtes-vous sûr de vouloir vous déconnecter ?');">
                            <i class="bi bi-box-arrow-right"></i>Déconnexion
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="main-content" id="mainContent">
                <!-- Welcome Card -->
                <div class="card welcome-card mb-4">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2>Bonjour, Administrateur</h2>
                                <p>Voici un aperçu de votre activité récente</p>
                            </div>
                            <div class="col-md-4 text-end">
                                <i class="bi bi-gem" style="font-size: 3rem; opacity: 0.3;"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Statistiques -->
                <div class="row mb-4">
                    <div class="col-md-4 mb-3">
                        <div class="card stat-card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="card-title">Réservations</h5>
                                        <h2 class="card-text"><?= htmlspecialchars($stats['reservations']) ?></h2>
                                    </div>
                                    <i class="bi bi-calendar-check"></i>
                                </div>
                                <a href="reservations/index.php" class="btn btn-sm btn-outline-primary mt-2">Voir toutes</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card stat-card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="card-title">Messages</h5>
                                        <h2 class="card-text"><?= htmlspecialchars($stats['messages']) ?></h2>
                                    </div>
                                    <i class="bi bi-envelope"></i>
                                </div>
                                <a href="messages/list.php" class="btn btn-sm btn-outline-primary mt-2">Voir tous</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card stat-card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="card-title">Événements</h5>
                                        <h2 class="card-text"><?= htmlspecialchars($stats['evenements']) ?></h2>
                                    </div>
                                    <i class="bi bi-calendar-event"></i>
                                </div>
                                <a href="evenements/list.php" class="btn btn-sm btn-outline-primary mt-2">Gérer</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Graphique et Activité récente -->
                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="bi bi-bar-chart-line me-2"></i>Statistiques mensuelles</h5>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" id="chartDropdown" data-bs-toggle="dropdown">
                                        Cette année
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#">Cette année</a></li>
                                        <li><a class="dropdown-item" href="#">Ce mois</a></li>
                                        <li><a class="dropdown-item" href="#">Cette semaine</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="monthlyStatsChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-bell me-2"></i>Activité récente</h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="list-group list-group-flush">
                                    <?php foreach (array_merge($lastReservations, $lastMessages, $lastEvents) as $activity): ?>
                                    <div class="list-group-item border-0 py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <span class="avatar bg-<?= isset($activity['nom_prenoms']) ? 'primary' : (isset($activity['email']) ? 'info' : 'warning') ?>">
                                                    <i class="bi bi-<?= isset($activity['nom_prenoms']) ? 'calendar-check' : (isset($activity['email']) ? 'envelope' : 'calendar-event') ?>"></i>
                                                </span>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1">
                                                    <?= isset($activity['nom_prenoms']) ? 'Nouvelle réservation' : (isset($activity['email']) ? 'Nouveau message' : 'Nouvel événement') ?>
                                                </h6>
                                                <small class="text-muted">
                                                    <?= isset($activity['nom_prenoms']) ? htmlspecialchars($activity['nom_prenoms']) : 
                                                    (isset($activity['email']) ? htmlspecialchars($activity['email']) : 
                                                    htmlspecialchars($activity['titre'])) ?>
                                                </small>
                                            </div>
                                            <div class="text-end">
                                                <small class="text-muted"><?= date('d/m', strtotime($activity['date_creation'] ?? $activity['date'] ?? 'now')) ?></small>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Derniers messages -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-envelope me-2"></i>Derniers messages</h5>
                        <a href="messages/list.php" class="btn btn-sm btn-primary">Voir tous</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Email</th>
                                        <th>Message</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($lastMessages as $message): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($message['nom']) ?></td>
                                        <td><a href="mailto:<?= htmlspecialchars($message['email']) ?>"><?= htmlspecialchars($message['email']) ?></a></td>
                                        <td class="text-truncate" style="max-width: 200px;" title="<?= htmlspecialchars($message['message']) ?>">
                                            <?= htmlspecialchars(substr($message['message'], 0, 50)) ?>...
                                        </td>
                                        <td><?= date('d/m/Y H:i', strtotime($message['date_creation'] ?? $message['date'])) ?></td>
                                        <td>
                                            <a href="messages/view.php?id=<?= $message['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i>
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

        // Graphique statistiques
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('monthlyStatsChart').getContext('2d');
            const chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'],
                    datasets: [{
                        label: 'Réservations',
                        data: [12, 19, 3, 5, 2, 3, 15, 18, 10, 12, 8, 14],
                        backgroundColor: 'rgba(7, 64, 40, 0.1)',
                        borderColor: 'rgba(7, 64, 40, 1)',
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true
                    }, {
                        label: 'Messages',
                        data: [8, 15, 5, 7, 4, 6, 10, 12, 8, 9, 7, 11],
                        backgroundColor: 'rgba(194, 158, 95, 0.1)',
                        borderColor: 'rgba(194, 158, 95, 1)',
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                padding: 20
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                drawBorder: false
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>