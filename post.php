<?php 
include('includes/header.php'); 

if(!isset($_GET['id'])) {
    die('<h1 class="mt-4 text-center">Error 404 - Postimi nuk u gjet!</h1>');   
}

$id = intval($_GET['id']); 

$stm = $pdo->prepare("SELECT * FROM `posts` WHERE `id` = ?");
$stm->execute([$id]);
$post = $stm->fetch(PDO::FETCH_ASSOC);

if(!$post) {
    die('<h1 class="mt-4 text-center">Postimi nuk u gjet!</h1>');
}

$author_stm = $pdo->prepare("SELECT * FROM `users` WHERE `id` = ?");
$author_stm->execute([$post['user_id']]);
$author = $author_stm->fetch(PDO::FETCH_ASSOC);

$media_stm = $pdo->prepare("SELECT * FROM `media` WHERE `post_id` = ?");
$media_stm->execute([$id]);
$media = $media_stm->fetchAll(PDO::FETCH_ASSOC);

if(count($media) == 0) {
    $media[] = ['name' => 'noimage.jpg'];
}

$comments_stm = $pdo->prepare("SELECT * FROM `comments` WHERE `post_id` = ?");
$comments_stm->execute([$id]);
$comments = $comments_stm->fetchAll(PDO::FETCH_ASSOC);

if(isset($_POST['comment_btn'])) {
    $content = $_POST['comment'];
    $user_id = $_POST['user_id'];
    $post_id = $_POST['post_id'];

    $sql = "INSERT INTO `comments` (`user_id`, `post_id`, `content`) VALUES (?, ?, ?)";
    $stm = $pdo->prepare($sql);

    if($stm->execute([$user_id, $post_id, $content])) {
        header('Location: post.php?id='.$post_id);
        exit;
    }
}

$post_categories = [];
$cat_stm = $pdo->prepare("SELECT categories.name FROM categories INNER JOIN category_post ON category_post.category_id = categories.id WHERE category_post.post_id = ?");
$cat_stm->execute([$id]);
while($cat = $cat_stm->fetch(PDO::FETCH_ASSOC)) {
    $post_categories[] = $cat['name'];
}

$related_posts = [];
if(!empty($post_categories)) {
    $placeholders = implode(',', array_fill(0, count($post_categories), '?'));
    $rp_sql = "SELECT DISTINCT posts.* FROM posts 
               INNER JOIN category_post ON category_post.post_id = posts.id 
               INNER JOIN categories ON categories.id = category_post.category_id 
               WHERE categories.name IN ($placeholders) AND posts.id != ?";
    $rp_stm = $pdo->prepare($rp_sql);
    $params = array_merge($post_categories, [$id]);
    $rp_stm->execute($params);
    while($rp = $rp_stm->fetch(PDO::FETCH_ASSOC)) {
        $related_posts[] = $rp;
    }
}
?>

<!-- Product Detail Section -->
<section class="product-detail py-5">
    <div class="container">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb-modern">
                <li><a href="index.php"><i class="bi bi-house me-1"></i> Ballina</a></li>
                <li><a href="posts.php">Produktet</a></li>
                <li class="active"><?= $post['title'] ?></li>
            </ol>
        </nav>

        <div class="row g-5">
            <!-- Main Content -->
            <div class="col-lg-8">
                <div class="product-detail-card">
                    <!-- Product Gallery -->
                    <div class="product-gallery mb-4">
                        <?php if(count($media) > 1): ?>
                        <div id="postSlider" class="carousel slide product-slider" data-bs-ride="carousel">
                            <div class="carousel-indicators">
                                <?php foreach($media as $isp => $sp): ?>
                                    <button 
                                    type="button" 
                                    data-bs-target="#postSlider" 
                                    data-bs-slide-to="<?= $isp ?>" 
                                    <?php if($isp === 0): ?>
                                    class="active" 
                                    aria-current="true"
                                    <?php endif; ?>  
                                    aria-label="Slide <?= $isp + 1 ?>">
                                    </button>
                                <?php endforeach; ?>
                            </div>
                            <div class="carousel-inner rounded-3">
                                <?php foreach($media as $isp => $sp): ?>
                                    <div class="carousel-item <?= ($isp === 0) ? 'active' : '' ?>">
                                        <img src="post_images/<?= $sp['name'] ?>" class="d-block w-100 product-main-image" alt="<?= $post['title'] ?>" />
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#postSlider" data-bs-slide="prev">
                                <span class="carousel-nav-btn"><i class="bi bi-chevron-left"></i></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#postSlider" data-bs-slide="next">
                                <span class="carousel-nav-btn"><i class="bi bi-chevron-right"></i></span>
                            </button>
                        </div>
                        
                        <!-- Thumbnails -->
                        <div class="product-thumbnails mt-3">
                            <?php foreach($media as $isp => $sp): ?>
                                <img src="post_images/<?= $sp['name'] ?>" 
                                     class="thumbnail <?= ($isp === 0) ? 'active' : '' ?>" 
                                     alt="Thumbnail <?= $isp + 1 ?>"
                                     data-bs-target="#postSlider" 
                                     data-bs-slide-to="<?= $isp ?>">
                            <?php endforeach; ?>
                        </div>
                        <?php else: ?>
                            <img src="post_images/<?= $media[0]['name'] ?>" class="product-main-image rounded-3 w-100" alt="<?= $post['title'] ?>" />
                        <?php endif; ?>
                    </div>

                    <!-- Product Info -->
                    <div class="product-info">
                        <h1 class="product-detail-title"><?= $post['title'] ?></h1>
                        
                        <div class="product-meta-info mb-4">
                            <div class="meta-item">
                                <i class="bi bi-person-circle"></i>
                                <span><?= $author['fullname'] ?></span>
                            </div>
                            <div class="meta-item">
                                <i class="bi bi-calendar3"></i>
                                <span><?= date('d M Y', strtotime($post['created_at'])) ?></span>
                            </div>
                            <div class="meta-item">
                                <i class="bi bi-eye"></i>
                                <span><?= $post['views'] ?> shikime</span>
                            </div>
                        </div>

                        <?php if(count($post_categories) > 0): ?>
                        <div class="product-categories mb-4">
                            <?php foreach($post_categories as $cat): ?>
                                <span class="category-tag"><i class="bi bi-tag me-1"></i><?= $cat ?></span>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>

                        <div class="product-description">
                            <?= $post['content'] ?>
                        </div>

                        <div class="product-actions mt-4">
                            <a href="contact.php" class="btn btn-primary-custom btn-lg">
                                <i class="bi bi-chat-dots me-2"></i> Na Kontaktoni për Porosi
                            </a>
                            <a href="posts.php" class="btn btn-outline-custom btn-lg">
                                <i class="bi bi-arrow-left me-2"></i> Kthehu tek Produktet
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="sidebar-modern">
                    <h4 class="sidebar-title">
                        <i class="bi bi-grid me-2"></i> Produkte të Ngjashme
                    </h4>
                    
                    <?php if(count($related_posts) > 0): ?>
                        <div class="related-products">
                            <?php foreach($related_posts as $rpost): ?>
                                <div class="related-product-card">
                                    <?php
                                        $irpstm = $pdo->prepare("SELECT * FROM `media` WHERE `post_id` = ? LIMIT 1");
                                        $irpstm->execute([$rpost['id']]);
                                        $rpimage = $irpstm->fetch();
                                        $rp_image_name = ($rpimage) ? $rpimage['name'] : 'noimage.jpg';
                                    ?>
                                    <img src="post_images/<?= $rp_image_name ?>" alt="<?= $rpost['title'] ?>" class="related-image">
                                    <div class="related-content">
                                        <h5><?= $rpost['title'] ?></h5>
                                        <a href="post.php?id=<?= $rpost['id'] ?>" class="btn btn-sm btn-outline-custom">
                                            Shiko <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="no-related text-center py-4">
                            <i class="bi bi-inbox display-4 text-muted"></i>
                            <p class="text-muted mt-2">Nuk ka produkte të ngjashme</p>
                        </div>
                    <?php endif; ?>

                    <!-- Contact CTA -->
                    <div class="sidebar-cta mt-4">
                        <h5><i class="bi bi-telephone me-2"></i> Keni Pyetje?</h5>
                        <p>Na kontaktoni për më shumë informata rreth këtij produkti.</p>
                        <a href="contact.php" class="btn btn-cta-sidebar w-100">
                            <i class="bi bi-whatsapp me-2"></i> Shkruani në WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('includes/footer.php'); ?>