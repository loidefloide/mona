<?php 
include 'includes/auth.php';
checkAuth();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .sidebar { min-height: 100vh; }
        .card { transition: transform 0.2s; }
        .card:hover { transform: scale(1.02); }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 bg-dark sidebar">
                <div class="text-center text-white py-4">
                    <h4>Dashboard Admin</h4>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link text-white active" href="dashboard.php">
                            <i class="bi bi-speedometer2 me-2"></i>Tableau de bord
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="reservations/index.php">
                            <i class="bi bi-calendar-check me-2"></i>Réservations
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="messages/list.php">
                            <i class="bi bi-envelope me-2"></i>Messages
                        </a>
                    </li>
                  
                    <li class="nav-item">
                        <a class="nav-link text-white" href="news/list.php">
                            <i class="bi bi-newspaper me-2"></i>Actualités
                        </a>
                    </li>
                    <li class="nav-item mt-3">
                        <a class="nav-link text-danger" href="logout.php" onclick="return confirm('Êtes-vous sûr de vouloir vous déconnecter ?');">
                            <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                        </a>
                        <!-- <a href="logout.php" class="btn btn-outline-light btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir vous déconnecter ?');">
                            <i class="bi bi-box-arrow-right"></i>
                            <span class="d-none d-md-inline">Déconnexion</span>
                        </a> -->
                    </li>
                </ul>
            </div>