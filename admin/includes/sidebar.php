<?php if(!defined('PLANNINGPRO')) die('Accès direct interdit'); ?>
<div class="container-fluid">
    <div class="row">
        <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-white sidebar shadow">
            <div class="position-sticky pt-3">
                <h6 class="sidebar-heading px-3 mb-1 text-muted">Gestion BH</h6>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage === 'dashboard') ? 'active' : '' ?>" href="dashboard.php">
                            <i class="bi bi-speedometer2 me-2"></i>Tableau de bord
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage === 'employees') ? 'active' : '' ?>" href="employees/list.php">
                            <i class="bi bi-people me-2"></i>Employés
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage === 'leaves') ? 'active' : '' ?>" href="leaves/list.php">
                            <i class="bi bi-calendar-x me-2"></i>Congés
                            <span class="badge bg-danger float-end">3</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage === 'requests') ? 'active' : '' ?>" href="requests/list.php">
                            <i class="bi bi-envelope-paper me-2"></i>Demandes
                        </a>
                    </li>
                    <li class="nav-item">
                        <hr class="my-1">
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage === 'settings') ? 'active' : '' ?>" href="settings.php">
                            <i class="bi bi-gear me-2"></i>Paramètres
                        </a>
                    </li>
                </ul>
            </div>
        </nav>