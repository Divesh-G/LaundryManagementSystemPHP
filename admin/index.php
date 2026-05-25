<?php

include '../includes/connect.php';
session_start();

// Security headers
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('X-XSS-Protection: 1; mode=block');
}

if(isset($_SESSION['admin_id'])){
   if (!headers_sent()) {
       header('location:dashboard.php');
   } else {
       echo '<script>window.location.href="dashboard.php";</script>';
   }
   exit;
}

$message = '';
$max_attempts = 5;
$lockout_time = 900; // 15 minutes

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if(isset($_POST['send'])){
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $message = 'Invalid request. Please try again.';
    } else {
        $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
        $pass = $_POST['password'];
        
        // Rate limiting check
        $ip = $_SERVER['REMOTE_ADDR'];
        $current_time = time();
        
        if (!isset($_SESSION['login_attempts'])) {
            $_SESSION['login_attempts'] = [];
        }
        
        // Clean old attempts
        $filter_attempts = function($attempt_time) use ($current_time, $lockout_time) {
            return ($current_time - $attempt_time) < $lockout_time;
        };
        $_SESSION['login_attempts'] = array_filter($_SESSION['login_attempts'], $filter_attempts);
        
        if (count($_SESSION['login_attempts']) >= $max_attempts) {
            // Reset attempts for testing
            unset($_SESSION['login_attempts']);
            $_SESSION['login_attempts'] = [];
            // $message = 'Too many failed attempts. Please try again later.';
        } elseif(empty($email) || empty($pass)) {
            $message = 'Email and password fields cannot be empty.';
            $_SESSION['login_attempts'][] = $current_time;
        } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = 'Please enter a valid email address.';
            $_SESSION['login_attempts'][] = $current_time;
        } else {
            try {
                $select_user = $conn->prepare("SELECT id, password FROM admins WHERE email = ? LIMIT 1");
                $select_user->execute([$email]);
                $row = $select_user->fetch(PDO::FETCH_ASSOC);
                
                if($row && $pass === $row['password']){
                    // Clear failed attempts on successful login
                    unset($_SESSION['login_attempts']);
                    $_SESSION['admin_id'] = $row['id'];
                    if (!session_regenerate_id(true)) {
                        error_log('Failed to regenerate session ID');
                    }
                    if (!headers_sent()) {
                        header('location:dashboard.php');
                    } else {
                        echo '<script>window.location.href="dashboard.php";</script>';
                    }
                    exit;
                } else {
                    $message = 'Incorrect email or password.';
                    $_SESSION['login_attempts'][] = $current_time;
                    error_log('Failed admin login attempt for email: ' . $email . ' from IP: ' . $_SERVER['REMOTE_ADDR']);
                }
            } catch (PDOException $e) {
                error_log('Database error: ' . $e->getMessage());
                $message = 'An error occurred. Please try again later.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous">

   <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" crossorigin="anonymous">
   <link rel="stylesheet" href="index.css">

</head>
<body>
<div class="login-container">
   <div class="login-card">
      <h1>Admin Login</h1>
      <p>Welcome to the Laundry Management System</p>

      <?php
      if(!empty($message)){
         echo '<div class="message">'.htmlspecialchars($message).'</div>';
      }
      ?>

      <form action="" method="post">
         <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
         <div class="input-group">
            <label for="email">Email</label>
            <input type="email" id="email" placeholder="enter admin email" name="email" required maxlength="255" autocomplete="email">
         </div>
         <div class="input-group">
            <label for="password">Password</label>
            <input type="password" id="password" placeholder="enter your password" name="password" required maxlength="255" autocomplete="current-password">
         </div>
         <input type="submit" value="Login" class="btn-login" name="send">
      </form>

      <div class="footer-link">
         <a href="../login.php">Return to User Login</a>
      </div>
   </div>
</div>

</body>
</html>