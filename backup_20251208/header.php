<?php
    session_start();
    include('settings.php');
    include('database.php');


    if(isset($_GET['action']) && ($_GET['action'] === 'logout')) {
        unset($_SESSION['id']);
        unset($_SESSION['is_loggedin']);
        unset($_SESSION['fullname']);
        unset($_SESSION['email']);
        header('Location: index.php');
    }
    if(isset($_SESSION['is_loggedin']) && isset($_SESSION['id'])) {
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
    <link href="assets/css/style.css" type="text/css" rel="stylesheet"/> 
</head>
<body>
    <!-- <nav class="navbar navbar-expand-lg bg-transparent">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="post_images/llogoja.png" alt="Logo" style="height:45px; width:auto; margin-right:8px;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto me-4 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link nav-hover" href="index.php">Ballina</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-hover" href="posts.php">Produktet</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-hover" href="about.php">Rreth Nesh</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-hover" href="contact.php">Kontakti</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-hover" href="#" role="button"  aria-expanded="false" style="color:red;">
                            /* <?= isset($_SESSION['is_loggedin']) ? $_SESSION['fullname'] : 'Guest' ?> */
                        </a>    
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link  nav-hover dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color:red;">
                            /* <?= isset($_SESSION['is_loggedin']) ? $_SESSION['fullname'] : 'Admininistratori' ?> */
                        </a>
                        <ul class="dropdown-menu">
                            <?php if(isset($_SESSION['is_loggedin'])): ?>
                                <li><a class="dropdown-item" href="dashboard.php">Shto Postime</a></li>
                                <li><a class="dropdown-item" href="profile.php">Edito profilin</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="?action=logout">C'Kycuni</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item" href="login.php">Kycu</a></li>
                                <li><a class="dropdown-item" href="register.php">Regjistrohu</a></li>
                            <?php endif; ?>
                        </ul>
                    </li>
                </ul>
                <input class="form-control w-25" name="search" type="search" placeholder="Kerkoni.." aria-label="Search" style="color:red;"/>    
                </form>
            </div>
        </div>
    </nav>   -->

    <nav class="navbar navbar-expand-lg bg-transparent">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="post_images/llogoja.png" alt="Logo" style="height:45px; width:auto; margin-right:8px;">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto me-4 mb-lg-0">
                
                <!-- Always Visible -->
                <li class="nav-item">
                    <a class="nav-link nav-hover" href="index.php">Ballina</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-hover" href="posts.php">Produktet</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-hover" href="about.php">Rreth Nesh</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-hover" href="contact.php">Kontakti</a>
                </li>

                <!-- Admin Panel Appears ONLY for Admin -->
                <?php if(isset($_SESSION['is_loggedin']) && $_SESSION['role'] === 'admin'): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link nav-hover dropdown-toggle" href="#" role="button"
                       data-bs-toggle="dropdown" aria-expanded="false">
                        <?= $_SESSION['fullname'] ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="dashboard.php">Shto Postime</a></li>
                        <li><a class="dropdown-item" href="profile.php">Edito profilin</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="admin/logout.php">C'kycu</a></li>
                    </ul>
                </li>
                <?php endif; ?>

            </ul>

            <!-- Search box -->
            <input class="form-control w-25" name="search" type="search"
                placeholder="Kerkoni.." aria-label="Search" style="color:red;" />
        </div>
    </div>
</nav>

