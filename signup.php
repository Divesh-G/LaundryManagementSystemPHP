<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Create Your Account | LMS</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" integrity="sha256-yUoNxsvX+Vo8Trj3lZ/Y5ZBf8HlBFsB6Xwm7rH75/9E=" crossorigin="anonymous" />

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous">
   <link rel="icon" href="images/favicon.ico" type="image/x-icon">
   <link rel="stylesheet" href="css/style.css">
   <style>
      body {
         background: linear-gradient(to right, #eaf3fc, #f8f9fa);
      }
      .booking .book-form{
         background: #fff;
         border-radius: 12px;
         box-shadow: 0 8px 25px rgba(0,0,0,0.1);
         padding: 2.5rem;
         border-top: 5px solid #0078ff;
      }
      .book-form .inputBox input, .book-form .inputBox select {
         transition: all 0.3s ease;
      }
      .book-form .inputBox input:focus, .book-form .inputBox select:focus {
         border-color: #0078ff;
         box-shadow: 0 0 5px rgba(0, 120, 255, 0.5);
      }
      .login-link {
         text-align: center;
         margin-top: 2rem;
         font-size: 1.5rem;
         color: var(--light-black);
      }
      .login-link a {
         color: var(--main-color);
         text-decoration: underline;
      }
   </style>

</head>
<body>
   


<!-- <section class="header">

   <a href="index.php" class="logo">Laundry Management System</a>

   <nav class="navbar">
      <a href="index.php">Home</a>
      <a href="login.php">Login</a>
   </nav>

   <div id="menu-btn" class="fas fa-bars"></div>

</section> -->

<div class="heading" style="background:url(images/footer-bg.jpg) no-repeat">
   <h2 style="font-size: 50px;  color:white;">Register to Laundry Management System</h2>
</div>


<section class="booking">

<h3 class="heading-title">Enter Your Details</h3>

<form action="signup_form.php" method="post" class="book-form">

   <div class="flex">
      <div class="inputBox">
            <span>Name :</span>
            <input type="text" placeholder="enter your name" name="name" required>
      </div>
      <div class="inputBox">
            <span>Email :</span>
            <input type="email" placeholder="enter your email" name="email" required>
      </div>
      <div class="inputBox">
            <span>Password :</span>
            <input type="password" placeholder="enter your password" name="password" required pattern=".{8,}" title="Password must be at least 8 characters long.">
      </div>
      <div class="inputBox">
            <span>Confirm Password :</span>
            <input type="password" placeholder="confirm your password" name="confirm_password" required>
      </div>
      <div class="inputBox">
            <span>Phone No :</span>
            <input type="tel" placeholder="enter your number" name="phone" required pattern="[0-9]{10,}" title="Phone number should be at least 10 digits.">
      </div>
      <div class="inputBox">
            <span>Address :</span>
            <input type="text" placeholder="enter your address" name="address" required>
      </div>
      <div class="inputBox">
            <span>Security Question :</span>
            <select name = "securityquestion" class = "box drp_btn">
               <option value = "color">What is your favourite color?</option>
               <option value = "father">What is your father's name?</option>
               <option value = "petspecies">Which animal is your pet?</option>
               <option value = "petname">What is the name of your pet?</option>
               <option value = "number">What is your favourite number?</option>
               <option value = "cricketer">Who's your favourite cricketer?</option>

            </select>
         </div>
         <div class="inputBox">
            <span>Answer of Security Question :</span>
            <input type="text" placeholder="enter your appropriate answer of security question" name="securityanswer" required>
      </div>
   </div>
   <center>
   <input type="submit" value="submit" class="btn" name="send">
</center>
 <div class="login-link">
      <p>Already have an account? <a href="login.php">Login here</a></p>
   </div>
</form>

</section>



















<!-- <section class="footer">

   <div class="box-container">

      <div class="box">
         <h3>Quick Links</h3>
         <a href="home.php"> <i class="fas fa-angle-right"></i> Home</a>
         <a href="about.php"> <i class="fas fa-angle-right"></i> About</a>
         <a href="package.php"> <i class="fas fa-angle-right"></i> Package</a>
         <a href="book.php"> <i class="fas fa-angle-right"></i> Book</a>
      </div>

      <div class="box">
         <h3>HelpDesk</h3>
         <a href="https://www.indiatravelforum.in"> <i class="fas fa-angle-right"></i>Ask Your Queries</a>
         <a href="about.php"> <i class="fas fa-angle-right"></i> about us</a>
         <a href="https://en.wikipedia.org/wiki/Privacy_policy"> <i class="fas fa-angle-right"></i> privacy policy</a>
         <a href="terms.php"> <i class="fas fa-angle-right"></i> terms of use</a>
      </div>

      <div class="box">
         <h3>Contact Us</h3>
         <a href="contact.php"> <i class="fas fa-phone"></i> Satya Narayan Mohapatra </a>
         <a href="contact.php"> <i class="fas fa-phone"></i> Chiranjib Parida </a>
         <a> <i class="fas fa-envelope"></i> wanderlush@gmail.com </a>
         <a> <i class="fas fa-map"></i> Bhubaneswar,Odisha,India</a>
      </div>

      <div class="box">
         <h3>Social Media Handles</h3>
         <a href="www.facebook.com"> <i class="fab fa-facebook-f"></i> Facebook </a>
         <a href="www.twitter.com"> <i class="fab fa-twitter"></i> Twitter </a>
         <a href="www.instagram.com"> <i class="fab fa-instagram"></i> Instagram </a>
         <a href="www.linkedin.com"> <i class="fab fa-linkedin"></i> Linkedin </a>
      </div>

   </div>

   <div class="credit">All rights reserved!</div>

</section>

 footer section ends -->









<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js" integrity="sha256-zSwVYXyqtWeUVNGHdZ40b0kTHc7sAp7ppwkWExMZpjM=" crossorigin="anonymous" onerror="console.error('Failed to load Swiper library')" onload="try { if (typeof Swiper === 'undefined') console.warn('Swiper not available'); } catch(e) { console.error('Script error:', e); }"></script> 

<script src="js/script.js"></script>

</body>
</html>