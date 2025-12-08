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

<section class="post">
    <div class="container">
        <div class="row">
            <div class="col-8">
                <h2><?= $post['title'] ?></h2>
                <p>Author: <?= $author['fullname'] ?> | Published at: <?= $post['created_at'] ?></p>

                <?php if(count($media) > 1): ?>
                <div id="postSlider" class="carousel slide">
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
                            aria-label="Slide 1">
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <div class="carousel-inner">
                        <?php foreach($media as $isp => $sp): ?>
                            <div class="carousel-item <?= ($isp === 0) ? 'active' : '' ?>">
                                <img src="post_images/<?= $sp['name'] ?>" class="d-block w-100" alt="" />
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#postSlider" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#postSlider" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
                <?php else: ?>
                    <img src="post_images/<?= $media[0]['name'] ?>" class="d-block w-100" alt="" />
                <?php endif; ?>

                <div class="mt-4">
                    <?= $post['content'] ?>
                </div>
                <div class="mt-4">
                    <a href="posts.php" class="btn btn-custom btn-sm mb-4"> Ktheu tek Postimet</a>
                </div>
            </div>
            
            <div class="col-lg-3 offset-lg-1 offset-sm-0 col-sm-12">
                <h4>Related posts</h4>
                <?php if(count($related_posts) > 0): ?>
                <div class="row mt-4">
                    <?php foreach($related_posts as $rpost): ?>
                        <div class="col-12">
                            <div class="card mb-3">
                                <div class="card-body">
                                    <?php
                                        $irpstm = $pdo->prepare("SELECT * FROM `media` WHERE `post_id` = ? LIMIT 1");
                                        $irpstm->execute([$rpost['id']]);
                                        $rpimage = $irpstm->fetch();
                                    ?>
                                    <img src="post_images/<?= $rpimage['name'] ?>" alt="<?= $rpost['title'] ?>" class="img-fluid mb-4">
                                    <h3><?= $rpost['title'] ?></h3>
                                    <a href="post.php?id=<?= $rpost['id'] ?>">Lexo me shume</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                    Nuk ka produkte te ngjashme!
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include('includes/footer.php'); ?>