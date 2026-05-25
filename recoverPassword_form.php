<?php
session_start();
if (!isset($_SESSION["client_email"])) {
   header('location:login.php');
   exit();
}
$emailFromDB = $_SESSION["client_email"];

include 'includes/connect.php';

if (isset($_POST['send-pass'])) {
   $newPW = $_POST['new_pass'];
   $reNewPW = $_POST['re_new_pass'];

   if (empty($newPW) || empty($reNewPW)) {
      echo '<script>alert("Password fields cannot be empty.");location.href="recoverPassword.php";</script>';
      exit();
   }

   if ($newPW === $reNewPW) {
      try {
         // Hash the new password securely
         $new_hashed_password = password_hash($newPW, PASSWORD_DEFAULT);

         // Update the password in the clients table
         $stmt = $conn->prepare("UPDATE clients SET password = ? WHERE email = ?");
         if ($stmt->execute([$new_hashed_password, $emailFromDB])) {
            session_destroy(); // Log the user out to force re-login with new password
            echo '<script>alert("Password Updated Successfully. Please Login Again.");location.href="login.php";</script>';
         } else {
            echo '<script>alert("Failed to update password. Please try again.");location.href="recoverPassword.php";</script>';
         }
      } catch (PDOException $e) {
         error_log('Database error: ' . $e->getMessage());
         echo '<script>alert("An error occurred. Please try again later.");location.href="recoverPassword.php";</script>';
      }
   } else {
      echo '<script>alert("Passwords do not match. Please try again.");location.href="recoverPassword.php";</script>';
   }
} else {
   echo 'Something went wrong, please try again!';
}
?>
<html>
<link rel="stylesheet" href="css/style.css">
<!-- <center>
<h1>Booking created successfully,sit back we'll contact you soon.</h1><br>
<div class="btn" onclick="location.href='http://localhost/phpdibash/index.php';">Return To Home</div>
      
</center> -->
   </html> 