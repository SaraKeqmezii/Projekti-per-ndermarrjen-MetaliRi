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

<section class="about">
    <div class="container">
        <div class="text-center mb-4 mt-5">
            <img src="post_images/1764159905_metalirislider.jpg"  class="profile-img mb-3"alt="Logo e Metali Ri" class="about-logo">
        </div>
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <p class="company-info my-3">
                    Metali Ri është kompania që ofron tavolina dhe karrika druri dhe metali të cilësisë së lartë,
                    të përshtatura për çdo ambient – shtëpi, restorante dhe zyra. Ne kombinojmë dizajnin modern me qëndrueshmërinë,
                    duke siguruar mobilje funksionale dhe të bukura për çdo klient.
                </p>
            </div>
        </div>
        <div class="row text-center mt-5 g-3"> 
            <div class="col-md-4 mb-4">
                <div class="border border-3 border-danger p-4 rounded"> 
                    <i class="bi bi-stars value-icon"></i>
                    <h5 class="mt-2">Cilësi e Lartë</h5>
                    <p>Produkte  dhe të dizajnuara me kujdes.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="border border-3 border-danger p-4 rounded">
                    <i class="bi bi-people value-icon"></i>
                    <h5 class="mt-2">Shërbim Profesional</h5>
                    <p>Konsulencë dhe mbështetje për çdo klient.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="border border-3 border-danger p-4 rounded">
                    <i class="bi bi-brush value-icon"></i>
                    <h5 class="mt-2">Dizajn Modern</h5>
                    <p>Mobilje estetike për çdo ambient.</p>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-center gap-3 mt-4">
            <a href="posts.php" class="btn btn-outline-danger btn-lg cta-btn">Shiko Produktet</a>
            <a href="contact.php" class="btn btn-outline-danger btn-lg cta-btn">Na Kontaktoni</a>
        </div>
    </div>
</section>

<?php include('includes/footer.php'); ?>