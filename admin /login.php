<?php 
session_start();

// Database connection
include('../includes/database.php');

// If already logged in as admin, redirect to dashboard
if(isset($_SESSION['is_loggedin']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: dashboard.php");
    exit;
}

$login_form_errors = [];
$login_success = false;

if(isset($_POST['login_btn'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $login_form_errors[] = "Email nuk është valid!";
    }

    if(count($login_form_errors) === 0) {
        $sql = "SELECT * FROM `users` WHERE `email` = ? AND `role` = 'admin'";
        $stm = $pdo->prepare($sql);
        
        if($stm->execute([$email])) {
            $user = $stm->fetch();

            if($user && password_verify($password, $user['password'])) {
                $_SESSION['id'] = $user['id'];
                $_SESSION['is_loggedin'] = true;
                $_SESSION['fullname'] = $user['fullname'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                header('Location: dashboard.php');
                exit();
            } else {
                $login_form_errors[] = 'Kredencialet janë gabim!';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Metali Ri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 50%, #1a1a1a 100%);
            position: relative;
            overflow: hidden;
        }
        
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="1" fill="rgba(234,10,10,0.1)"/></svg>') repeat;
            background-size: 50px 50px;
            opacity: 0.5;
        }
        
        .login-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }
        
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 50px 40px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 35px;
        }
        
        .login-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #ea0a0a, #ff4444);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 10px 30px rgba(234, 10, 10, 0.3);
        }
        
        .login-icon i {
            font-size: 2rem;
            color: white;
        }
        
        .login-header h1 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 5px;
        }
        
        .login-header p {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #1a1a1a;
            font-size: 0.9rem;
        }
        
        .form-group label i {
            margin-right: 8px;
            color: #ea0a0a;
        }
        
        .form-control {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #ea0a0a;
            background: white;
            box-shadow: 0 0 0 4px rgba(234, 10, 10, 0.1);
        }
        
        .btn-login {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #ea0a0a, #c20202);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(234, 10, 10, 0.4);
        }
        
        .btn-login i {
            margin-right: 8px;
        }
        
        .alert-error {
            background: rgba(234, 10, 10, 0.1);
            border-left: 4px solid #ea0a0a;
            color: #ea0a0a;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        
        .alert-error i {
            margin-right: 8px;
        }
        
        .back-link {
            text-align: center;
            margin-top: 25px;
        }
        
        .back-link a {
            color: #6c757d;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }
        
        .back-link a:hover {
            color: #ea0a0a;
        }
        
        .back-link a i {
            margin-right: 5px;
        }
        
        /* Floating shapes */
        .shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
        }
        
        .shape-1 {
            width: 300px;
            height: 300px;
            background: #ea0a0a;
            top: -100px;
            right: -100px;
        }
        
        .shape-2 {
            width: 200px;
            height: 200px;
            background: #ea0a0a;
            bottom: -50px;
            left: -50px;
        }
    </style>
</head>
<body>
    <div class="shape shape-1"></div>
    <div class="shape shape-2"></div>
    
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-icon">
                    <i class="bi bi-shield-lock"></i>
                </div>
                <h1>Admin Panel</h1>
                <p>Kyçuni për të menaxhuar faqen</p>
            </div>
            
            <?php if(count($login_form_errors) > 0): ?>
                <div class="alert-error">
                    <i class="bi bi-exclamation-triangle"></i>
                    <?php foreach($login_form_errors as $error): ?>
                        <?= $error ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <?php if(isset($_GET['logout']) && $_GET['logout'] == '1'): ?>
                <div class="alert alert-success" style="background: rgba(40,167,69,0.1); border-left: 4px solid #28a745; color: #28a745; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                    <i class="bi bi-check-circle me-2"></i>
                    Jeni çkyçur me sukses!
                </div>
            <?php endif; ?>
            
            <form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST">
                <div class="form-group">
                    <label for="email">
                        <i class="bi bi-envelope"></i> Email
                    </label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="admin@example.com" required>
                </div>
                
                <div class="form-group">
                    <label for="password">
                        <i class="bi bi-key"></i> Fjalëkalimi
                    </label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                </div>
                
                <button type="submit" name="login_btn" class="btn-login">
                    <i class="bi bi-box-arrow-in-right"></i> Kyçu
                </button>
            </form>
            
            <div class="back-link">
                <a href="../index.php">
                    <i class="bi bi-arrow-left"></i> Kthehu në faqen kryesore
                </a>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>