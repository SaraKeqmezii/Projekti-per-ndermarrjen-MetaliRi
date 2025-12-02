      <!-- <footer class="py-4">
        <div class="container">
            <div class="d-flex justify-content-between">
                <p>Copyrights &copy; <?= $settings['title'] ?>, <?= date('Y') ?></p>
                <p> E krijuar nga: <a href="#" class="text-decoration-none"> S.K </a></p>
            </div>
       </div>
        
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script>
        
        const search = document.querySelector("input[name='search']")

        if(search) {
            search.addEventListener('keyup', e => {
                switch(e.keyCode) {
                    case 13:
                        window.location.href = `http://localhost/bc10/blog/posts.php?q=${e.target.value}`
                        break;
                }
            })
        }
    </script>
</body>
</html> -->

<footer class="py-4">
    <div class="container">
        <div class="row text-center text-md-start align-items-center">
            
            <!-- Informacioni i kompanisë me ikona -->
            <div class="col-md-6 mb-3 mb-md-0">
                <p class="mb-1">
                    <i class="bi bi-telephone-fill me-2"></i> +383 44 123 456
                </p>
                <p class="mb-1">
                    <i class="bi bi-geo-alt-fill me-2"></i> Rruga e Qytetit 10, Prishtinë, Kosovë
                </p>
                <p class="mb-1">
                    <i class="bi bi-envelope-fill me-2"></i> info@metaliri.com
                </p>
            </div>

            <!-- Rrjetet sociale dhe krijuesi -->
            <div class="col-md-6 d-flex flex-column flex-md-row justify-content-md-end align-items-center gap-3">
                <a href="https://www.facebook.com/Metali.Ri?locale=fr_CA" target="_blank" class="text-decoration-none">
                    <i class="bi bi-facebook me-1"></i> Metali-Ri
                </a>
                <p class="mb-0">© <?= $settings['title'] ?>, <?= date('Y') ?></p>
            </div>
            <div class="col-md-6 d-flex flex-column flex-md-row justify-content-md-end align-items-right gap-3">
                <p class="mb-0 ms-end">E krijuar nga: <a href="#" class="text-decoration-none">S.K</a></p>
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