
<?php 
include('includes/header.php'); 

$tstm = $pdo->query("SELECT count(*) as 'total_posts' FROM `posts`");
$tresult = $tstm->fetch();
$total_posts = $tresult['total_posts'];

$active_page = isset($_GET['page']) ? $_GET['page'] : 1;
$per_page = 4;
$total_pages = ceil($total_posts / $per_page);
$offset = ($active_page - 1) * $per_page;

$posts = [];
$stm = $pdo->query("SELECT * FROM `posts` ORDER BY `id` DESC LIMIT $offset, $per_page");
while($post = $stm->fetch(PDO::FETCH_ASSOC)) {
    $posts[] = $post;
}

if(isset($_GET['q'])) {
    $q = $_GET['q'];
    if(strlen($q) >= 3) {
        $posts = [];
        $stm = $pdo->prepare("SELECT * FROM `posts` WHERE `posts`.`title` LIKE ? ORDER BY `posts`.`id` DESC");
        $stm->execute(['%' . $q . '%']);
        while($post = $stm->fetch()) {
            $posts[] = $post;
        }
    }
}
?>

<section class="products-page py-5">
    <div class="container">
        <!-- Page Header -->
        <div class="page-header text-center mb-5">
            <span class="page-badge">Koleksioni Ynë</span>
            <h1 class="page-title">Produktet Tona</h1>
            <p class="page-subtitle">Zbuloni gamën tonë të gjerë të mobiljeve cilësore</p>
        </div>

        <!-- Search Results Info -->
        <?php if(isset($_GET['q']) && strlen($_GET['q']) >= 3): ?>
        <div class="search-results-info mb-4">
            <div class="alert alert-info-custom">
                <i class="bi bi-search me-2"></i>
                Rezultatet për: <strong>"<?= htmlspecialchars($_GET['q']) ?>"</strong>
                <span class="ms-2">(<?= count($posts) ?> produkte u gjetën)</span>
                <a href="posts.php" class="btn btn-sm btn-outline-danger ms-3">
                    <i class="bi bi-x-circle me-1"></i> Pastro
                </a>
            </div>
        </div>
        <?php endif; ?>

        <!-- Products Grid -->
        <div class="row g-4">
            <?php if(count($posts) > 0): ?>
                <?php foreach($posts as $post): ?>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="product-card-modern">
                            <div class="product-image-wrapper">
                                <?php
                                    $istm = $pdo->prepare("SELECT * FROM `media` WHERE `post_id` = ? LIMIT 1");
                                    $istm->execute([$post['id']]);
                                    $image = $istm->fetch();
                                    $image_name = ($image === false) ? 'noimage.jpg' : $image['name'];
                                ?>
                                <img src="post_images/<?= $image_name ?>" alt="<?= $post['title'] ?>" class="product-image">
                                <div class="product-overlay">
                                    <a href="post.php?id=<?= $post['id'] ?>" class="btn btn-overlay">
                                        <i class="bi bi-eye me-1"></i> Shiko Detajet
                                    </a>
                                </div>
                            </div>
                            <div class="product-content">
                                <h3 class="product-title"><?= $post['title'] ?></h3>
                                <div class="product-meta">
                                    <span><i class="bi bi-calendar3 me-1"></i> <?= date('d M Y', strtotime($post['created_at'])) ?></span>
                                    <span><i class="bi bi-eye me-1"></i> <?= $post['views'] ?></span>
                                </div>
                                <a href="post.php?id=<?= $post['id'] ?>" class="btn btn-product w-100">
                                    Lexo më shumë <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="no-results text-center py-5">
                        <i class="bi bi-inbox display-1 text-muted"></i>
                        <h3 class="mt-3">Nuk u gjetën produkte</h3>
                        <p class="text-muted">Provoni të kërkoni diçka tjetër</p>
                        <a href="posts.php" class="btn btn-primary-custom">
                            <i class="bi bi-arrow-left me-1"></i> Kthehu te Produktet
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if(($total_pages > 1) && !isset($_GET['q'])): ?>
        <div class="pagination-wrapper mt-5">
            <nav aria-label="Page navigation">
                <ul class="pagination-modern justify-content-center">
                    <!-- Previous -->
                    <li class="page-item-modern <?= ($active_page <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link-modern" href="?page=<?= $active_page - 1 ?>">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    </li>
                    
                    <?php for($page = 1; $page <= $total_pages; $page++): ?>
                        <li class="page-item-modern <?= ($page == $active_page) ? 'active' : '' ?>">
                            <a class="page-link-modern" href="?page=<?= $page ?>"><?= $page ?></a>
                        </li>
                    <?php endfor; ?>
                    
                    <!-- Next -->
                    <li class="page-item-modern <?= ($active_page >= $total_pages) ? 'disabled' : '' ?>">
                        <a class="page-link-modern" href="?page=<?= $active_page + 1 ?>">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include('includes/footer.php'); ?>
