<footer class="footer-modern py-5">
    <div class="container">
        <div class="row gy-4">
           
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand mb-3">
                    <img src="<?= $baseUrl ?>post_images/llogoja.png" alt="Metali Ri Logo" style="height: 50px; width: auto;" class="mb-2">
                    <h5 class="text-white fw-bold mb-2"><?= $settings['title'] ?></h5>
                </div>
                <p class="footer-description text-white-50">
                    Mobilje cilësore nga druri dhe metali për çdo ambient - shtëpi, restorante dhe zyra.
                </p>
            </div>

           
            <div class="col-lg-2 col-md-6">
                <h6 class="footer-heading text-white fw-bold mb-3">Navigimi</h6>
                <ul class="footer-links list-unstyled">
                    <li><a href="<?= $baseUrl ?>index.php"><i class="bi bi-chevron-right me-1"></i> Ballina</a></li>
                    <li><a href="<?= $baseUrl ?>posts.php"><i class="bi bi-chevron-right me-1"></i> Produktet</a></li>
                    <li><a href="<?= $baseUrl ?>about.php"><i class="bi bi-chevron-right me-1"></i> Rreth Nesh</a></li>
                    <li><a href="<?= $baseUrl ?>contact.php"><i class="bi bi-chevron-right me-1"></i> Kontakti</a></li>
                </ul>
            </div>

           
            <div class="col-lg-3 col-md-6">
                <h6 class="footer-heading text-white fw-bold mb-3">Kontakti</h6>
                <ul class="footer-contact list-unstyled">
                    <li class="d-flex align-items-start mb-2">
                        <i class="bi bi-geo-alt-fill text-danger me-2 mt-1"></i>
                        <span>Rruga e Qytetit 10, Prishtinë, Kosovë</span>
                    </li>
                    <li class="d-flex align-items-center mb-2">
                        <i class="bi bi-telephone-fill text-danger me-2"></i>
                        <a href="tel:+38344123456">+383 44 123 456</a>
                    </li>
                    <li class="d-flex align-items-center mb-2">
                        <i class="bi bi-envelope-fill text-danger me-2"></i>
                        <a href="mailto:info@metaliri.com">info@metaliri.com</a>
                    </li>
                </ul>
            </div>

            
            <div class="col-lg-3 col-md-6">
                <h6 class="footer-heading text-white fw-bold mb-3">Na Ndiqni</h6>
                <div class="footer-social mb-3">
                    <a href="https://www.facebook.com/Metali.Ri?locale=fr_CA" target="_blank" class="social-icon" title="Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="https://www.instagram.com/" target="_blank" class="social-icon" title="Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="https://wa.me/38344123456" target="_blank" class="social-icon" title="WhatsApp">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                </div>
                <p class="text-white-50 small">
                    <i class="bi bi-clock me-1"></i> E Hënë - E Shtunë: 08:00 - 18:00
                </p>
            </div>
        </div>

     
        <hr class="footer-divider my-4">

        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0 text-white-50 small">
                    © <?= date('Y') ?> <?= $settings['title'] ?>. Të gjitha të drejtat e rezervuara.
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <p class="mb-0 text-white-50 small">
                    Dizajnuar me <i class="bi bi-heart-fill text-danger"></i> nga <a href="#" class="footer-credit">S.K</a>
                </p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script>
    const search = document.querySelector("input[name='search']")
    if(search) {
        search.addEventListener('keyup', e => {
            if(e.keyCode === 13) {
                window.location.href = `http://localhost/bc10/metalri/posts.php?q=${e.target.value}`
            }
        })
    }
</script>
</body>
</html>