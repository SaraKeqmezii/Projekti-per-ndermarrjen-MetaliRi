<?php
    // Only start session if not already started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Detect base path for includes and links
    $scriptPath = dirname($_SERVER['SCRIPT_NAME']);
    $isAdminPage = strpos($scriptPath, 'admin') !== false;
    $basePath = $isAdminPage ? '../' : '';
    $baseUrl = $isAdminPage ? '../' : '';
    
    // Only include if not already included
    if (!isset($settings)) {
        include($basePath . 'settings.php');
    }
    if (!isset($pdo)) {
        include($basePath . 'includes/database.php');
    }

    if(isset($_GET['action']) && ($_GET['action'] === 'logout')) {
        unset($_SESSION['id']);
        unset($_SESSION['is_loggedin']);
        unset($_SESSION['fullname']);
        unset($_SESSION['email']);
        header('Location: ' . $baseUrl . 'index.php');
        exit;
    }
    if(isset($_SESSION['is_loggedin']) && isset($_SESSION['id']) && !isset($user)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $settings['title'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= $baseUrl ?>assets/css/style.css" type="text/css" rel="stylesheet"/> 
</head>
<body>
    <!-- Modern Navbar -->
    <nav class="navbar navbar-expand-lg navbar-modern fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="<?= $baseUrl ?>post_images/llogoja.png" alt="Logo" class="navbar-logo">
                <span class="brand-text ms-2">Metali-Ri</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto align-items-center">
                    
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $baseUrl ?>index.php">
                            <i class="bi bi-house-door me-1"></i> Ballina
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $baseUrl ?>posts.php">
                            <i class="bi bi-grid me-1"></i> Produktet
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $baseUrl ?>about.php">
                            <i class="bi bi-info-circle me-1"></i> Rreth Nesh
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $baseUrl ?>contact.php">
                            <i class="bi bi-envelope me-1"></i> Kontakti
                        </a>
                    </li>

                    <!-- Search -->
                    <li class="nav-item ms-lg-3">
                        <div class="search-box">
                            <input type="search" name="search" class="search-input" placeholder="Kërko...">
                            <i class="bi bi-search search-icon"></i>
                        </div>
                    </li>

                    <!-- Admin Panel -->
                    <?php if(isset($_SESSION['is_loggedin']) && isset($user) && $user['role'] === 'admin'): ?>
                    <li class="nav-item dropdown ms-lg-2">
                        <a class="nav-link dropdown-toggle admin-dropdown" href="#" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-1"></i> <?= $_SESSION['fullname'] ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-modern dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= $isAdminPage ? 'dashboard.php' : 'admin /dashboard.php' ?>"><i class="bi bi-plus-circle me-2"></i>Shto Postime</a></li>
                            <li><a class="dropdown-item" href="<?= $baseUrl ?>profile.php"><i class="bi bi-pencil-square me-2"></i>Edito profilin</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= $isAdminPage ? 'logout.php' : 'admin /logout.php' ?>"><i class="bi bi-box-arrow-right me-2"></i>C'kyçu</a></li>
                        </ul>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Spacer for fixed navbar -->
    <div class="navbar-spacer"></div>