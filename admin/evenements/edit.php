<?php
require __DIR__ . '/../../traitement/connexion.php';
include '../includes/auth.php';
checkAuth();

if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit();
}

$id = $_GET['id'];

// Récupérer l'événement existant
try {
    $stmt = $conn->prepare("SELECT * FROM evenements WHERE id = ?");
    $stmt->execute([$id]);
    $event = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$event) {
        header("Location: list.php");
        exit();
    }
} catch (PDOException $e) {
    die("Erreur de base de données : " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Traitement du formulaire
    $titre = $_POST['titre'];
    $mot_cle = $_POST['mot_cle'];
    $description = $_POST['description'];
    $date_evenement = $_POST['date_evenement'];
    $heure = $_POST['heure'];
    $bouton_texte = $_POST['bouton_texte'];
    $bouton_icone = $_POST['bouton_icone'];
    $statut = $_POST['statut'];
    
    // Configuration upload
    $uploadDir = __DIR__ . '/../../uploads/evenements/';
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    $maxSize = 2 * 1024 * 1024; // 2Mo
    $illustration = $event['illustration'];

    if (!empty($_FILES['illustration']['name'])) {
        // Vérifications
        if (!in_array($_FILES['illustration']['type'], $allowedTypes)) {
            $_SESSION['error'] = "Type de fichier non autorisé";
            header("Location: edit.php?id=".$id);
            exit();
        }

        if ($_FILES['illustration']['size'] > $maxSize) {
            $_SESSION['error'] = "Fichier trop volumineux (max 2Mo)";
            header("Location: edit.php?id=".$id);
            exit();
        }

        $extension = pathinfo($_FILES['illustration']['name'], PATHINFO_EXTENSION);
        $filename = uniqid('event_').'.'.$extension;

        if (move_uploaded_file($_FILES['illustration']['tmp_name'], $uploadDir.$filename)) {
            // Supprimer l'ancienne image si elle existe
            if (!empty($illustration) && file_exists($uploadDir.$illustration)) {
                @unlink($uploadDir.$illustration);
            }
            $illustration = $filename;
        }
    }
    
    try {
        $stmt = $conn->prepare("UPDATE evenements SET 
                              titre = ?, mot_cle = ?, description = ?, 
                              illustration = ?, date_evenement = ?, heure = ?,
                              bouton_texte = ?, bouton_icone = ?, statut = ?
                              WHERE id = ?");
        $stmt->execute([
            $titre, $mot_cle, $description, $illustration, 
            $date_evenement, $heure, $bouton_texte, $bouton_icone, $statut, $id
        ]);
        
        $_SESSION['success'] = "Événement mis à jour avec succès";
        header("Location: list.php");
        exit();
    } catch (PDOException $e) {
        $_SESSION['error'] = "Erreur de mise à jour : " . $e->getMessage();
        header("Location: edit.php?id=".$id);
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un Événement - Dashboard Administrateur</title>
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
        
        .form-label {
            font-weight: 500;
            color: var(--vert);
        }
        
        .form-control, .form-select {
            border-radius: 5px;
            padding: 0.75rem 1rem;
            border: 1px solid #ddd;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--dore);
            box-shadow: 0 0 0 0.25rem rgba(194, 158, 95, 0.25);
        }
        
        .preview-image {
            max-width: 200px;
            max-height: 200px;
            margin-top: 10px;
            border-radius: 5px;
        }
        
        .current-image {
            max-width: 200px;
            max-height: 200px;
            border-radius: 5px;
            margin-bottom: 10px;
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
                    <h2 class="mb-0"><i class="bi bi-calendar-event me-2"></i>Modifier un Événement</h2>
                    <a href="list.php" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left me-1"></i>Retour à la liste
                    </a>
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
                
                <!-- Formulaire -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Modifier l'Événement</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="titre" class="form-label">Titre *</label>
                                    <input type="text" class="form-control" id="titre" name="titre" 
                                           value="<?= htmlspecialchars($event['titre']) ?>" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="mot_cle" class="form-label">Mots-clés</label>
                                    <input type="text" class="form-control" id="mot_cle" name="mot_cle"
                                           value="<?= htmlspecialchars($event['mot_cle']) ?>" placeholder="Séparés par des virgules">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="date_evenement" class="form-label">Date *</label>
                                    <input type="date" class="form-control" id="date_evenement" name="date_evenement"
                                           value="<?= htmlspecialchars($event['date_evenement']) ?>" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="heure" class="form-label">Heure</label>
                                    <input type="text" class="form-control" id="heure" name="heure"
                                           value="<?= htmlspecialchars($event['heure']) ?>" placeholder="19h - Minuit">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="5"><?= htmlspecialchars($event['description']) ?></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="bouton_texte" class="form-label">Texte du bouton</label>
                                    <input type="text" class="form-control" id="bouton_texte" name="bouton_texte"
                                           value="<?= htmlspecialchars($event['bouton_texte'] ?? 'Réserver') ?>">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="bouton_icone" class="form-label">Icône du bouton</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="<?= htmlspecialchars($event['bouton_icone'] ?? 'fas fa-ticket-alt') ?>"></i></span>
                                        <input type="text" class="form-control" id="bouton_icone" name="bouton_icone"
                                               value="<?= htmlspecialchars($event['bouton_icone'] ?? 'fas fa-ticket-alt') ?>">
                                    </div>
                                    <small class="text-muted">Utilisez les classes Font Awesome (ex: fas fa-ticket-alt)</small>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="illustration" class="form-label">Illustration</label>
                                <input type="file" class="form-control" id="illustration" name="illustration" accept="image/*">
                                <small class="text-muted">Formats acceptés: JPG, PNG, WEBP (max 2Mo)</small>
                                
                                <?php if (!empty($event['illustration'])): ?>
                                    <div class="mt-3">
                                        <p class="mb-2">Image actuelle:</p>
                                        <img src="/uploads/evenements/<?= htmlspecialchars($event['illustration']) ?>" 
                                             class="current-image img-thumbnail">
                                        <div class="form-check mt-2">
                                            <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image">
                                            <label class="form-check-label" for="remove_image">
                                                Supprimer cette image
                                            </label>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <img id="imagePreview" src="#" alt="Aperçu de la nouvelle image" class="preview-image img-thumbnail" style="display: none;">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Statut</label>
                                <select class="form-select" name="statut">
                                    <option value="actif" <?= ($event['statut'] === 'actif') ? 'selected' : '' ?>>Actif</option>
                                    <option value="inactif" <?= ($event['statut'] === 'inactif') ? 'selected' : '' ?>>Inactif</option>
                                </select>
                            </div>
                            
                            <div class="d-flex justify-content-end gap-2">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-save me-1"></i>Enregistrer
                                </button>
                                <a href="list.php" class="btn btn-outline-secondary px-4">
                                    <i class="bi bi-x-circle me-1"></i>Annuler
                                </a>
                            </div>
                        </form>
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

        // Aperçu de l'image uploadée
        document.getElementById('illustration').addEventListener('change', function(e) {
            const preview = document.getElementById('imagePreview');
            const file = e.target.files[0];
            
            if (file) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        });
    </script>
</body>
</html>