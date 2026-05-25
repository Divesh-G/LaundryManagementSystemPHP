<?php
include 'includes/connect.php';
session_start();

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

// Check if already logged in
if(isset($_SESSION['client_email'])){
   header('Location: home.php');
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
        
        // Rate limiting
        $current_time = time();
        
        if (!isset($_SESSION['login_attempts'])) {
            $_SESSION['login_attempts'] = [];
        }
        
        // Clean old attempts
        $_SESSION['login_attempts'] = array_filter($_SESSION['login_attempts'], function($attempt_time) use ($current_time, $lockout_time) {
            return ($current_time - $attempt_time) < $lockout_time;
        });
        
        if (count($_SESSION['login_attempts']) >= $max_attempts) {
            $message = 'Too many failed attempts. Please try again later.';
        } elseif(empty($email) || empty($pass)) {
            $message = 'Email and password fields cannot be empty.';
            $_SESSION['login_attempts'][] = $current_time;
        } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = 'Please enter a valid email address.';
            $_SESSION['login_attempts'][] = $current_time;
        } else {
            try {
                $select_user = $conn->prepare("SELECT id, email, password FROM clients WHERE email = ? LIMIT 1");
                $select_user->execute([$email]);
                $row = $select_user->fetch(PDO::FETCH_ASSOC);

                if($row && !empty($row['password']) && password_verify($pass, $row['password'])) {
                    // Clear failed attempts on successful login
                    unset($_SESSION['login_attempts']);
                    $_SESSION['client_email'] = $row['email'];
                    $_SESSION['client_id'] = $row['id'];
                    $_SESSION['just_logged_in'] = true; // Flag for welcome message
                    session_regenerate_id(true);
                    header('Location: home.php');
                    exit;
                } else {
                    $message = 'Incorrect email or password.';
                    $_SESSION['login_attempts'][] = $current_time;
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
   <title>Login | Laundry Management System</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   <link rel="icon" href="images/favicon.ico" type="image/x-icon">
   <style>
      @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
      * {
         margin: 0;
         padding: 0;
         box-sizing: border-box;
         font-family: 'Poppins', sans-serif;
      }
      body {
         display: flex;
         height: 100vh;
         overflow: hidden;
      }
      .login-container {
         display: flex;
         width: 100%;
         height: 100%;
      }
      .login-branding {
         width: 50%;
         background: url('images/laundry_bg.jpg') no-repeat center center;
         background-size: cover;
         display: flex;
         flex-direction: column;
         justify-content: center;
         align-items: center;
         color: white;
         text-align: center;
         padding: 40px;
         position: relative;
      }
      .login-branding::before {
         content: '';
         position: absolute;
         top: 0;
         left: 0;
         width: 100%;
         height: 100%;
         backdrop-filter: blur(3px); /* Apply a blur effect to the background */
         background: linear-gradient(to top, rgba(0,0,0,0.4), transparent); /* Soften the gradient */
      }
      .branding-content {
         position: relative;
         z-index: 2;
      }
      .branding-content h1 {
         font-size: 48px;
         font-weight: 700;
         margin-bottom: 15px;
         color: #E0F7FA; /* A soft, light cyan for a clean look */
      }
      .branding-content p {
         font-size: 18px;
         font-weight: 300;
      }
      .login-form-container {
         width: 50%;
         display: flex;
         justify-content: center;
         align-items: center;
         background-color: #f8f9fa;
         padding: 40px;
      }
      .login-form {
         width: 100%;
         max-width: 400px;
      }
      .login-form h2 {
         font-size: 32px;
         color: #333;
         margin-bottom: 10px;
         text-align: center;
      }
      .login-form .sub-heading {
         font-size: 16px;
         color: #777;
         text-align: center;
         margin-bottom: 30px;
      }
      .input-group {
         position: relative;
         margin-bottom: 25px;
      }
      .input-group i {
         position: absolute;
         left: 15px;
         top: 50%;
         transform: translateY(-50%);
         color: #aaa;
      }
      .input-group input {
         width: 100%;
         padding: 15px 15px 15px 45px;
         border: 1px solid #ddd;
         border-radius: 8px;
         font-size: 16px;
         transition: border-color 0.3s, box-shadow 0.3s;
      }
      .input-group input:focus {
         outline: none;
         border-color: #667eea;
         box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
      }
      .options {
         display: flex;
         justify-content: space-between;
         align-items: center;
         margin-bottom: 30px;
         font-size: 14px;
      }
      .options a {
         color: #667eea;
         text-decoration: none;
      }
      .options a:hover {
         text-decoration: underline;
      }
      .btn-login {
         width: 100%;
         padding: 15px;
         border: none;
         border-radius: 8px;
         background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
         color: white;
         font-size: 18px;
         font-weight: 600;
         cursor: pointer;
         transition: transform 0.2s, box-shadow 0.2s;
         box-shadow: 0 4px 15px rgba(102, 126, 234, 0.25);
      }
      .btn-login:hover {
         transform: translateY(-2px);
         background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
         box-shadow: 0 6px 20px rgba(102, 126, 234, 0.35);
      }
      .signup-link {
         text-align: center;
         margin-top: 30px;
         font-size: 15px;
         color: #555;
      }
      .signup-link a {
         color: #667eea;
         font-weight: 600;
         text-decoration: none;
      }
      .signup-link a:hover {
         text-decoration: underline;
      }

      @media (max-width: 768px) {
         .login-branding {
            display: none; /* Hide branding on mobile */
         }
         .login-form-container {
            width: 100%;
         }
      }
   </style>
</head>
<body>
   <div class="login-container">
      <div class="login-branding">
         <div class="branding-content">
            <h1>Welcome Back!</h1>
            <p>Your clean clothes are just a login away.</p>
         </div>
      </div>
      <div class="login-form-container">
         <form action="login.php" method="post" class="login-form">
            <h2>Client Login</h2>
            <p class="sub-heading">Enter your credentials to access your account.</p>
            
            <?php if(!empty($message)): ?>
            <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center;">
               <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
            </div>
            <?php endif; ?>
            
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

            <div class="input-group">
               <i class="fas fa-user"></i>
               <input type="email" placeholder="Enter Your Email" name="email" required maxlength="255" autocomplete="email">
            </div>

            <div class="input-group">
               <i class="fas fa-lock"></i>
               <input type="password" placeholder="Enter Your Password" name="password" required maxlength="255" autocomplete="current-password">
            </div>

            <div class="options">
               <div></div> <!-- Empty div for spacing -->
               <a href="forgetpassword.php">Forgot Password?</a>
            </div>

            <button type="submit" class="btn-login" name="send">Login</button>

            <div class="signup-link">
               Don't have an account? <a href="signup.php">Sign up here</a>
            </div>
            <div class="signup-link" style="margin-top: 15px;">
               Or <a href="index.php">Return to Home Page</a>
            </div>
         </form>
      </div>
   </div>

</body>
</html>
