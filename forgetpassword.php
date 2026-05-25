<?php

include 'includes/connect.php';
session_start();

if(isset($_SESSION['client_email'])){ header('location:home.php'); }

if(isset($_POST['send'])){

   $email = $_POST['email'];
   $securityquestion = $_POST['securityquestion'];
   $securityanswer = $_POST['securityanswer'];

   if(empty($email) || empty($securityquestion) || empty($securityanswer) )
   {
      $message = 'Fields cannot be empty';
   }
   else{

      $select_user = $conn->prepare("SELECT * FROM clients WHERE email = ? AND security_question = ? AND security_answer = ?");
      $select_user->execute([$email, $securityquestion, $securityanswer]);
      $row = $select_user->fetch(PDO::FETCH_ASSOC);

      if($select_user->rowCount() > 0){
         $_SESSION["client_email"] = $row["email"];
         header('location:recoverPassword.php');
         exit();
      }else{
         $message = 'Credentials do not match. Please try again.';
      }
   }
}

?>
<!DOCTYPE html>
<html lang="en" style="background-color: #f8f9fa;">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Recover Account | Laundry Management System</title>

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
         background: url('images/laundrybg1.png') no-repeat center center;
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
         filter: blur(3px); /* Blur the background image */
         background: linear-gradient(to top, rgba(0,0,0,0.7), transparent); /* Keep the gradient overlay */
      }
      .branding-content {
         position: relative;
         z-index: 2;
      }
      .branding-content h1 {
         font-size: 48px;
         font-weight: 700;
         margin-bottom: 15px;
         color: #FFFFFF; /* Changed text color to white for better visibility */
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
         max-width: 450px;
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
      .input-group input, .input-group select {
         width: 100%;
         padding: 15px 15px 15px 45px;
         border: 1px solid #ddd;
         border-radius: 8px;
         font-size: 16px;
         transition: border-color 0.3s, box-shadow 0.3s;
         -webkit-appearance: none; /* Removes default styling for select on iOS */
         -moz-appearance: none; /* Removes default styling for select on Firefox */
         appearance: none; /* Removes default styling for select */
         background-color: white;
      }
      .input-group input:focus, .input-group select:focus {
         outline: none;
         border-color: #0078ff;
         box-shadow: 0 0 0 3px rgba(0, 120, 255, 0.2);
      }
      .btn-recover {
         width: 100%;
         padding: 15px;
         border: none;
         border-radius: 8px;
         background: linear-gradient(45deg, #0078ff, #00aaff);
         color: white;
         font-size: 18px;
         font-weight: 600;
         cursor: pointer;
         transition: transform 0.2s, box-shadow 0.2s;
         box-shadow: 0 4px 15px rgba(0, 120, 255, 0.25);
      }
      .btn-recover:hover {
         transform: translateY(-2px);
         box-shadow: 0 6px 20px rgba(0, 120, 255, 0.35);
      }
      .login-link {
         text-align: center;
         margin-top: 30px;
         font-size: 15px;
         color: #555;
      }
      .login-link a {
         color: #0078ff;
         font-weight: 600;
         text-decoration: none;
      }
      .login-link a:hover {
         text-decoration: underline;
      }
      .error-message {
         color: #d93025;
         background: #f8d7da;
         border: 1px solid #f5c6cb;
         padding: 10px 15px;
         border-radius: 8px;
         text-align: center;
         margin-bottom: 20px;
         font-size: 15px;
      }
   </style>

</head>
<body>
   <div class="login-container">
      <div class="login-branding">
         <div class="branding-content">
            <h1>Forgot Your Password?</h1>
            <p>No worries! Recover your account in just a few steps.</p>
         </div>
      </div>
      <div class="login-form-container">
         <form action="forgetpassword.php" method="post" class="login-form">
            <h2>Account Recovery</h2>
            <p class="sub-heading">Please verify your identity to proceed.</p>

            <?php if(isset($message)): ?>
               <div class="error-message"><?php echo $message; ?></div>
            <?php endif; ?>

            <div class="input-group">
               <i class="fas fa-envelope"></i>
               <input type="email" id="email" placeholder="Enter your email address" name="email" required>
            </div>

            <div class="input-group">
               <i class="fas fa-question-circle"></i>
               <select name="securityquestion" id="securityquestion" required>
                  <option value="" disabled selected>Select your security question</option>
                  <option value="color">What is your favourite color?</option>
                  <option value="father">What is your father's name?</option>
                  <option value="petspecies">Which animal is your pet?</option>
                  <option value="petname">What is the name of your pet?</option>
                  <option value="number">What is your favourite number?</option>
                  <option value="cricketer">Who's your favourite cricketer?</option>
               </select>
            </div>

            <div class="input-group">
               <i class="fas fa-comment-dots"></i>
               <input type="text" id="securityanswer" placeholder="Enter your secret answer" name="securityanswer" required>
            </div>

            <button type="submit" class="btn-recover" name="send">Recover Account</button>

            <div class="login-link">
               Remembered your password? <a href="login.php">Login here</a>
            </div>
         </form>
      </div>
   </div>
</body>
</html>