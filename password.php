<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Change Password</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   <?php
   session_start();
   if (!isset($_SESSION["client_email"])) {
      header("Location: login.php");
      exit;
   }
   
   include 'includes/connect.php';
   $emailFromDB = $_SESSION["client_email"] ?? '';
   ?>

<?php include 'includes/header.php'; ?>


<div class="heading" style="background:url(images/header-bg-3.png) no-repeat">
   <h1></h1>
</div>


<section class="booking">

   <h1 class="heading-title">Update Your Password</h1>

   <form action="password_form.php" method="post" class="book-form">

      <div class="flex">
         <div class="inputBox">
            <span>Current Password :</span>
            <input  type="password" placeholder="enter your current password"  name="curr_pass" required>
         </div>
         <div class="inputBox">
            <span>New Password :</span>
            <input  type="password"  placeholder="enter your new password" name="new_pass" required>
         </div>
         <div class="inputBox">
            <span>Re-enter New Password :</span>
            <input  type="password" placeholder="re-enter your new password" name="re_new_pass" required>
         </div>

         </div>
         <style>
               .drp_btn{
                  min-width:100%;
                  padding: 1.2rem 1.4rem;
                  font-size: 1.6rem;
                  color: var(--light-black);
                  text-transform: none;
                  margin-top: 1.5rem;
                  border:1px solid black;
               }
            </style>
            
      </div>
      <center>
      <input type="submit" value="Update Password" class="btn" name="send-pass">
</center>

   </form>
</section>




<?php include 'includes/footer.php'; ?>



<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>

<script src="js/script.js"></script>

</body>
</html>