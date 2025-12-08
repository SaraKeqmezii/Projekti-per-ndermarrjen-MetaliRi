<?php 
// Process form BEFORE any HTML output
$contact_form_errors = [];

if(isset($_POST['send_btn'])){
    $fullname = $_POST['fullname'];
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $subject = $_POST['subject'];
    $message = $_POST['message'];
   
    // Only validate email if one is provided
    if(!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)){
        $contact_form_errors[] = "Email nuk është valid";
    }  

    if(count($contact_form_errors) === 0) {
        // Original message format - email shown even if empty
        $message_text = "Emri: $fullname%0AEmail: $email%0AKerkesa: $subject%0AMesazhi: $message";

        $whatsapp_number = "38344249198";

        $whatsapp_url = "https://wa.me/$whatsapp_number?text=$message_text";

        header("Location: $whatsapp_url");
        exit;
    }
}

// NOW include header (which outputs HTML)
include('includes/header.php'); 
?>

<!-- Contact Hero -->
<section class="contact-hero">
    <div class="container">
        <div class="contact-hero-content text-center">
            <span class="page-badge">Kontakt</span>
            <h1 class="contact-hero-title">Na Kontaktoni</h1>
            <p class="contact-hero-subtitle">Jemi këtu për t'ju ndihmuar me çdo pyetje</p>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-section py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Contact Info -->
            <div class="col-lg-5">
                <div class="contact-info-card">
                    <h3 class="contact-info-title">Informata Kontakti</h3>
                    <p class="contact-info-text">Na kontaktoni përmes formës ose drejtpërdrejt në numrin tonë.</p>
                    
                    <div class="contact-info-list">
                        <div class="contact-info-item">
                            <div class="contact-icon">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <div class="contact-details">
                                <h5>Adresa</h5>
                                <p>Rruga e Qytetit 10, Prishtinë, Kosovë</p>
                            </div>
                        </div>
                        
                        <div class="contact-info-item">
                            <div class="contact-icon">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                            <div class="contact-details">
                                <h5>Telefoni</h5>
                                <p><a href="tel:+38344249198">+383 44 249 198</a></p>
                            </div>
                        </div>
                        
                        <div class="contact-info-item">
                            <div class="contact-icon">
                                <i class="bi bi-envelope-fill"></i>
                            </div>
                            <div class="contact-details">
                                <h5>Email</h5>
                                <p><a href="mailto:info@metaliri.com">info@metaliri.com</a></p>
                            </div>
                        </div>
                        
                        <div class="contact-info-item">
                            <div class="contact-icon">
                                <i class="bi bi-clock-fill"></i>
                            </div>
                            <div class="contact-details">
                                <h5>Orari</h5>
                                <p>E Hënë - E Shtunë: 08:00 - 18:00</p>
                            </div>
                        </div>
                    </div>

                    <div class="contact-social">
                        <a href="https://www.facebook.com/Metali.Ri" target="_blank" class="social-btn">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="https://wa.me/38344249198" target="_blank" class="social-btn whatsapp">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                        <a href="https://www.instagram.com/" target="_blank" class="social-btn instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="contact-form-card">
                    <h3 class="form-title">Dërgoni Mesazh</h3>
                    <p class="form-subtitle">Plotësoni formularin dhe do t'ju kontaktojmë së shpejti.</p>
                    
                    <?php if(count($contact_form_errors) > 0): ?>
                        <div class="alert alert-danger-modern">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <?php foreach($contact_form_errors as $error): ?>
                                <?= $error ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST" class="modern-form">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating-modern">
                                    <input type="text" name="fullname" id="fullname" class="form-input" placeholder=" " required>
                                    <label for="fullname"><i class="bi bi-person me-2"></i>Emri dhe Mbiemri</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating-modern">
                                    <input type="email" name="email" id="email" class="form-input" placeholder=" ">
                                    <label for="email"><i class="bi bi-envelope me-2"></i>Email <small class="text-muted">(Opsionale)</small></label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating-modern">
                                    <input type="text" name="subject" id="subject" class="form-input" placeholder=" " required>
                                    <label for="subject"><i class="bi bi-chat-left-text me-2"></i>Subjekti / Kërkesa</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating-modern">
                                    <textarea name="message" id="message" class="form-input form-textarea" placeholder=" " required></textarea>
                                    <label for="message"><i class="bi bi-pencil me-2"></i>Mesazhi juaj</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button name="send_btn" type="submit" class="btn btn-submit-modern">
                                    <i class="bi bi-whatsapp me-2"></i> Dërgo në WhatsApp
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('includes/footer.php'); ?>