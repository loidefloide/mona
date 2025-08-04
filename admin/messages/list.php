<?php
require __DIR__.'/../../traitement/connexion.php';
include '../includes/auth.php';
checkAuth();

// Traitement suppression
if (isset($_GET['delete'])) {
    try {
        $stmt = $conn->prepare("DELETE FROM messages WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        $_SESSION['success'] = "Message supprimé avec succès";
        header('Location: list.php');
        exit;
    } catch (PDOException $e) {
        $_SESSION['error'] = "Erreur lors de la suppression : " . $e->getMessage();
        header('Location: list.php');
        exit;
    }
}

// Pagination
$page = $_GET['page'] ?? 1;
$limit = 10;
$offset = ($page - 1) * $limit;

try {
    $query = $conn->prepare("
        SELECT *, DATE_FORMAT(date_creation, '%d/%m/%Y %H:%i') AS date_fr 
        FROM messages 
        ORDER BY date_creation DESC 
        LIMIT :limit OFFSET :offset
    ");
    $query->bindParam(':limit', $limit, PDO::PARAM_INT);
    $query->bindParam(':offset', $offset, PDO::PARAM_INT);
    $query->execute();
    $messages = $query->fetchAll(PDO::FETCH_ASSOC);

    $total = $conn->query("SELECT COUNT(*) FROM messages")->fetchColumn();
} catch (PDOException $e) {
    die("Erreur base de données : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages reçus - Dashboard Administrateur</title>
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
        
        .message-unread { 
            background-color: #f8f9fa; 
            font-weight: 500; 
        }
        .message-row:hover { 
            background-color: #e9ecef; 
        }
        .message-preview { 
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 200px;
            display: inline-block;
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
                        <a class="nav-link" href="../evenements/list.php">
                            <i class="bi bi-calendar-event"></i>Événements
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="list.php">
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
                    <h2 class="mb-0"><i class="bi bi-envelope me-2"></i>Messages reçus</h2>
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
                
                <!-- Tableau des messages -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Liste des messages</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Date</th>
                                        <th>Nom</th>
                                        <th>Email</th>
                                        <th>Téléphone</th>
                                        <th>Message</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($messages as $msg): ?>
                                    <tr class="message-row <?= isset($msg['statut']) && $msg['statut'] === 'non_lu' ? 'message-unread' : '' ?>">
                                        <td><?= htmlspecialchars($msg['date_fr']) ?></td>
                                        <td><?= htmlspecialchars($msg['nom']) ?></td>
                                        <td><a href="mailto:<?= htmlspecialchars($msg['email']) ?>"><?= htmlspecialchars($msg['email']) ?></a></td>
                                        <td><?= htmlspecialchars($msg['telephone']) ?></td>
                                        <td>
                                            <span class="message-preview" title="<?= htmlspecialchars($msg['message']) ?>">
                                                <?= htmlspecialchars(substr($msg['message'], 0, 50)) ?>
                                                <?= strlen($msg['message']) > 50 ? '...' : '' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-primary view-message" 
                                                    data-id="<?= $msg['id'] ?>"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#messageModal">
                                                <i class="bi bi-eye"></i> Voir
                                            </button>
                                            <a href="?delete=<?= $msg['id'] ?>" class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Supprimer ce message définitivement ?')">
                                                <i class="bi bi-trash"></i> Suppr.
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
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

                <!-- Modal pour afficher le message complet -->
                <div class="modal fade" id="messageModal" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title">Détail du message</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body" id="messageContent">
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

        // Gestion dynamique des messages
        document.querySelectorAll('.view-message').forEach(btn => {
            btn.addEventListener('click', async function() {
                const messageId = this.dataset.id;
                const modalContent = document.getElementById('messageContent');
                
                // Afficher un loader
                modalContent.innerHTML = `
                    <div class="text-center my-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                    </div>
                `;
                
                try {
                    const response = await fetch(`get_message.php?id=${messageId}`);
                    if (!response.ok) throw new Error('Erreur réseau');
                    
                    const data = await response.text();
                    modalContent.innerHTML = `
                        <div class="mb-3">
                            <h6>Contenu du message :</h6>
                            <div class="border p-3 bg-light">${data}</div>
                        </div>
                        <div class="small text-muted">
                            Message reçu le : ${this.closest('tr').querySelector('td:first-child').textContent}
                        </div>
                    `;
                    
                    // Marquer comme lu
                    await fetch(`update_status.php?id=${messageId}&status=lu`);
                    this.closest('tr').classList.remove('message-unread');
                    
                } catch (error) {
                    modalContent.innerHTML = `
                        <div class="alert alert-danger">
                            Erreur lors du chargement du message: ${error.message}
                        </div>
                    `;
                }
            });
        });
    </script>
</body>
</html>