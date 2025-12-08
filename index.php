<?php 
    include('includes/header.php'); 

    // Get latest posts with only their FIRST image for the slider
    $slider_posts = [];
    $slider_sql = "SELECT p.*, m.name as image_name, m.type as media_type 
                   FROM `posts` p 
                   INNER JOIN `media` m ON p.id = m.post_id 
                   WHERE m.id = (SELECT MIN(m2.id) FROM `media` m2 WHERE m2.post_id = p.id)
                   ORDER BY p.id DESC 
                   LIMIT 4";
    $slider_stm = $pdo->query($slider_sql);
        
    while($slide_post = $slider_stm->fetch()) {
        $slider_posts[] = $slide_post;
    }

    // Get popular posts with only their FIRST image
    $popular_posts = [];
    $popular_sql = "SELECT p.*, m.name as image_name, m.type as media_type 
                    FROM `posts` p 
                    INNER JOIN `media` m ON p.id = m.post_id 
                    WHERE m.id = (SELECT MIN(m2.id) FROM `media` m2 WHERE m2.post_id = p.id)
                    ORDER BY p.views DESC 
                    LIMIT 3";
    $popular_stm = $pdo->query($popular_sql);
        
    while($popular_post = $popular_stm->fetch()) {
        $popular_posts[] = $popular_post;
    }
?>

<?php if(count($slider_posts) > 0): ?>
<!-- Modern Hero Slider -->
<section class="hero-slider">
    <div id="latestPostsSlider" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <?php foreach($slider_posts as $isp => $sp): ?>
                <button 
                type="button" 
                data-bs-target="#latestPostsSlider" 
                data-bs-slide-to="<?= $isp ?>" 
                <?php if($isp === 0): ?>
                class="active" 
                aria-current="true"
                <?php endif; ?>  
                aria-label="Slide <?= $isp + 1 ?>">
                </button>
            <?php endforeach; ?>
        </div>
        <div class="carousel-inner">
            <?php foreach($slider_posts as $isp => $sp): ?>
                <div class="carousel-item <?= ($isp === 0) ? 'active' : '' ?>">
                    <div class="hero-slide">
                        <img src="post_images/<?= $sp['image_name'] ?>" class="hero-image" alt="<?= $sp['title'] ?>" />
                        <div class="hero-overlay"></div>
                        <div class="hero-content">
                            <div class="container">
                                <span class="hero-badge">Produkt i Ri</span>
                                <h1 class="hero-title"><?= $sp['title'] ?></h1>
                                <p class="hero-description"><?= substr(strip_tags($sp['content']), 0, 150) ?>...</p>
                                <a href="post.php?id=<?= $sp['id'] ?>" class="btn btn-hero">
                                    <i class="bi bi-arrow-right-circle me-2"></i> Shiko Detajet
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#latestPostsSlider" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#latestPostsSlider" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</section>
<?php endif; ?>

<!-- Features Section -->
<section class="features-section py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="bi bi-truck"></i>
                    </div>
                    <h5>Dërgim i Shpejtë</h5>
                    <p>Dërgojmë në të gjithë Kosovën brenda 2-3 ditëve</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5>Cilësi e Garantuar</h5>
                    <p>Produkte cilësore me garanci të plotë</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="bi bi-headset"></i>
                    </div>
                    <h5>Mbështetje 24/7</h5>
                    <p>Jemi gjithmonë të gatshëm t'ju ndihmojmë</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Popular Products Section -->
<section class="popular-posts-modern py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="section-badge">Produktet Tona</span>
            <h2 class="section-title">Produktet më të Kërkuara</h2>
            <p class="section-subtitle">Zbuloni koleksionin tonë të mobiljeve cilësore</p>
        </div>
        <div class="row g-4">
            <?php foreach($popular_posts as $post): ?>
            <div class="col-lg-4 col-md-6">
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <img src="post_images/<?= $post['image_name'] ?>" alt="<?= $post['title'] ?>" class="product-image">
                        <div class="product-overlay">
                            <a href="post.php?id=<?= $post['id'] ?>" class="btn btn-overlay">
                                <i class="bi bi-eye me-1"></i> Shiko
                            </a>
                        </div>
                        <span class="product-badge">
                            <i class="bi bi-fire"></i> Popular
                        </span>
                    </div>
                    <div class="product-content">
                        <h3 class="product-title"><?= $post['title'] ?></h3>
                        <div class="product-meta">
                            <span><i class="bi bi-eye me-1"></i> <?= $post['views'] ?> shikime</span>
                        </div>
                        <a href="post.php?id=<?= $post['id'] ?>" class="btn btn-product">
                            Lexo më shumë <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div> 
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5">
            <a href="posts.php" class="btn btn-primary-custom btn-lg">
                <i class="bi bi-grid me-2"></i> Shiko të Gjitha Produktet
            </a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content text-center">
            <h2>Keni nevojë për mobilje të personalizuara?</h2>
            <p>Na kontaktoni për të diskutuar projektin tuaj dhe për të marrë një ofertë të personalizuar</p>
            <a href="contact.php" class="btn btn-cta">
                <i class="bi bi-chat-dots me-2"></i> Na Kontaktoni Tani
            </a>
        </div>
    </div>
</section>

<?php include('includes/footer.php'); ?>