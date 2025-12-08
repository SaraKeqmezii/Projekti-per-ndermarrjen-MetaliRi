<?php 
include('includes/header.php'); 
$user_id = $settings['owner_id'];

if(isset($_SESSION['is_loggedin'])) {
    $user_id = $_SESSION['id'];
}

$sql = "SELECT * FROM `users` WHERE `id` = ?";
$stm = $pdo->prepare($sql);

if($stm->execute([$user_id])) {
    $user = $stm->fetch();
} else {
    header('Location: index.php');
}
?>

<!-- About Hero Section -->
<section class="about-hero">
    <div class="about-hero-overlay"></div>
    <div class="container">
        <div class="about-hero-content text-center">
            <span class="about-badge">Rreth Nesh</span>
            <h1 class="about-hero-title">Metali Ri</h1>
            <p class="about-hero-subtitle">Mobilje cilësore që transformojnë hapësirat tuaja</p>
        </div>
    </div>
</section>

<!-- About Story Section -->
<section class="about-story py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="about-image-wrapper">
                    <img src="post_images/metalirislider.jpg" alt="Metali Ri" class="about-main-image">
                    <div class="about-experience-badge">
                        <span class="years">10+</span>
                        <span class="text">Vite Eksperiencë</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-story-content">
                    <span class="section-badge">Historia Jonë</span>
                    <h2 class="section-title-left">Kush Jemi Ne?</h2>
                    <p class="about-text">
                        Metali Ri është kompania që ofron tavolina dhe karrika druri dhe metali të cilësisë së lartë,
                        të përshtatura për çdo ambient – shtëpi, restorante dhe zyra.
                    </p>
                    <p class="about-text">
                        Ne kombinojmë dizajnin modern me qëndrueshmërinë, duke siguruar mobilje funksionale 
                        dhe të bukura për çdo klient. Çdo produkt krijohet me kujdes dhe vëmendje ndaj detajeve.
                    </p>
                    <div class="about-stats">
                        <div class="stat-item">
                            <span class="stat-number">500+</span>
                            <span class="stat-label">Klientë të Kënaqur</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">1000+</span>
                            <span class="stat-label">Produkte të Shitura</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">100%</span>
                            <span class="stat-label">Cilësi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="about-values py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="section-badge">Vlerat Tona</span>
            <h2 class="section-title">Pse të Na Zgjidhni Ne?</h2>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="value-card">
                    <div class="value-icon-wrapper">
                        <i class="bi bi-stars"></i>
                    </div>
                    <h4>Cilësi e Lartë</h4>
                    <p>Produkte të qëndrueshme dhe të dizajnuara me kujdes të veçantë për detajet.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="value-card">
                    <div class="value-icon-wrapper">
                        <i class="bi bi-people"></i>
                    </div>
                    <h4>Shërbim Profesional</h4>
                    <p>Konsulencë dhe mbështetje profesionale për çdo klient dhe projekt.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="value-card">
                    <div class="value-icon-wrapper">
                        <i class="bi bi-brush"></i>
                    </div>
                    <h4>Dizajn Modern</h4>
                    <p>Mobilje estetike dhe moderne për çdo ambient dhe stil jetese.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="value-card">
                    <div class="value-icon-wrapper">
                        <i class="bi bi-truck"></i>
                    </div>
                    <h4>Dërgim i Shpejtë</h4>
                    <p>Dërgojmë në të gjithë Kosovën brenda 2-3 ditëve pune.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="value-card">
                    <div class="value-icon-wrapper">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h4>Garanci</h4>
                    <p>Të gjitha produktet tona vijnë me garanci të plotë cilësie.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="value-card">
                    <div class="value-icon-wrapper">
                        <i class="bi bi-heart"></i>
                    </div>
                    <h4>Përkushtim</h4>
                    <p>Punojmë me pasion për t'ju sjellë mobiljet më të mira.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="about-cta">
    <div class="container">
        <div class="cta-box">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h3>Jeni gati të transformoni hapësirën tuaj?</h3>
                    <p>Zbuloni koleksionin tonë ose na kontaktoni për një ofertë të personalizuar.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="posts.php" class="btn btn-white me-2 mb-2">
                        <i class="bi bi-grid me-1"></i> Shiko Produktet
                    </a>
                    <a href="contact.php" class="btn btn-outline-white mb-2">
                        <i class="bi bi-chat-dots me-1"></i> Na Kontaktoni
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('includes/footer.php'); ?>