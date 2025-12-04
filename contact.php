<?php 
include('includes/header.php'); 

$contact_form_errors = [];

if(isset($_POST['send_btn'])){
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    // Validation    
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $contact_form_errors[] = "Email nuk është valid";
    }  

    if(count($contact_form_errors) === 0) {
        // Formatimi i mesazhit për WhatsApp
        $message_text = "Emri: $fullname%0AEmail: $email%0AKerkesa: $subject%0AMesazhi: $message";

        // Numri juaj i WhatsApp (pa + ose me kod vendi)
        $whatsapp_number = "38344249198";

        // Linku i WhatsApp
        $whatsapp_url = "https://wa.me/$whatsapp_number?text=$message_text";

        // Redirect tek WhatsApp
        header("Location: $whatsapp_url");
        exit;
    }
}
?>

<section class="contact">
    <div class="container">
        <div class="row">
           <div class="col-8 mx-auto">
            <h2>Na kontaktoni:</h2>
            
             <?php if(count($contact_form_errors) > 0 ): ?>
                <ul>
                    <?php foreach($contact_form_errors as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST">
                <div class="form-group mb-3">
                    <label for="fullname" style="color: brown;"> Emri dhe mbiemri </label>
                    <input type="text" name="fullname" id="fullname" class="form-control" required/>
                </div>
                <div class="form-group mb-3">
                    <label for="email" style="color: brown;"> Emaili </label>
                    <input type="email" name="email" id="email" class="form-control" required/>
                </div>
                <div class="form-group mb-3">
                    <label for="subject" style="color: brown;"> Kerkesa </label>
                    <input type="text" name="subject" id="subject" class="form-control" required/>
                </div>
                <div class="form-group mb-3">
                    <label for="message" style="color: brown;"> Mesazhi </label>
                    <textarea name="message" id="message" class="form-control" required></textarea>
                </div>
                <button name="send_btn" type="submit" class="btn btn-custom btn-custom-lg" style="color: brown;"> Dergo </button>
            </form>
           </div> 
        </div>
    </div>
</section>

<?php include('includes/footer.php'); ?>

