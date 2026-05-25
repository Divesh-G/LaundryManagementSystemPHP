<?php
session_start();
if (!isset($_SESSION["client_email"])) {
    header("Location: login.php");
    exit();
}

include 'includes/connect.php';

$sessionEmail = $_SESSION["client_email"];

$stmt = $conn->prepare("SELECT id, email, name, username, profile_picture FROM clients WHERE email=?");
$stmt->execute([$sessionEmail]);
$client = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$client) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$displayName = !empty($client['username']) ? $client['username'] : $client['name'];
$profilePicture = $client['profile_picture'] ?? '';
$showWelcome = isset($_SESSION['just_logged_in']) && $_SESSION['just_logged_in'];
if ($showWelcome) {
    unset($_SESSION['just_logged_in']); // Clear the flag after showing
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Dashboard</title>
   <meta name="viewport" content="width=device-width, initial-scale=1.0">

   <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>

<body>

<!-- Welcome Message -->
<?php if ($showWelcome): ?>
<div id="welcomeMessage" class="welcome-message">
   <div class="welcome-overlay"></div>
   <div class="welcome-content">
      <div class="welcome-icon">
         <div class="profile-circle">
            <?php if (!empty($profilePicture) && file_exists('uploads/profiles/' . $profilePicture)): ?>
               <img src="uploads/profiles/<?php echo htmlspecialchars($profilePicture); ?>" alt="Profile" class="profile-image">
            <?php else: ?>
               <i class="fas fa-user-circle"></i>
            <?php endif; ?>
            <div class="sparkle-overlay">
               <i class="fas fa-sparkles sparkle-1"></i>
               <i class="fas fa-star sparkle-2"></i>
               <i class="fas fa-sparkles sparkle-3"></i>
            </div>
         </div>
      </div>
      <div class="welcome-text">
         <h1>Welcome Back!</h1>
         <h2><?php echo htmlspecialchars($displayName); ?></h2>
         <p>Your laundry management dashboard is ready</p>
         <div class="welcome-features">
            <span><i class="fas fa-calendar-check"></i> Book Services</span>
            <span><i class="fas fa-history"></i> Track Orders</span>
            <span><i class="fas fa-user-cog"></i> Manage Profile</span>
         </div>
      </div>
      <div class="loading-bar">
         <div class="loading-progress"></div>
      </div>
   </div>
</div>
<?php endif; ?>

<!-- HEADER -->
<?php include 'includes/header.php'; ?>

<!-- SLIDER -->
<section class="home">
   <div class="swiper home-slider">
      <div class="swiper-wrapper">

         <div class="swiper-slide slide" style="background:url(images/one.png) no-repeat">
            <div class="content">
               <span>Clean, Bright, Spotless</span>
               <h3>We Care Clothes Better</h3>
               <p>Professional laundry services with premium quality and care</p>
               <a href="book.php" class="btn">Book Now</a>
            </div>
         </div>

         <div class="swiper-slide slide" style="background:url(images/aaabc.jpg) no-repeat">
            <div class="content">
               <span>Fresh Clothes</span>
               <h3>Fresh Life</h3>
               <p>Experience the difference with our eco-friendly cleaning solutions</p>
               <a href="package.php" class="btn">View Packages</a>
            </div>
         </div>
         
         <div class="swiper-slide slide" style="background:url(images/aaaab.jpg) no-repeat">
            <div class="content">
               <span>Fast & Reliable</span>
               <h3>Same Day Service</h3>
               <p>Quick turnaround with pickup and delivery at your doorstep</p>
               <a href="#services" class="btn">Our Services</a>
            </div>
         </div>

      </div>
      <div class="swiper-pagination"></div>
   </div>
</section>

<!-- SERVICES -->
<section class="services">
   <h1 class="heading-title">Services We Offer</h1>
   <div class="box-container">

      <div class="box"><img src="images/cleaning-icon.png"><h3>Cleaning</h3></div>
      <div class="box"><img src="images/dry-cleaning-icon.png"><h3>Dry Cleaning</h3></div>
      <div class="box"><img src="images/stain_removal.png"><h3>Stain Removal</h3></div>
      <div class="box"><img src="images/ironing-icon.png"><h3>Ironing</h3></div>
      <div class="box"><img src="images/icons8-fabric-sample-92.png"><h3>Fabric Care</h3></div>
      <div class="box"><img src="images/icons8-bleach-92.png"><h3>Bleaching</h3></div>

   </div>
</section>

<!-- PRICING -->
<section class="home-packages" id="pricing">
   <h1 class="heading-title">Our Pricing</h1>

   <div class="box-container">

      <!-- MACHINE CLEANING -->
      <div class="box">
         <div class="image">
            <img src="images/machine_wash.jpg">
         </div>
         <div class="content">
            <h3>Machine Cleaning</h3>
            <p>
               Top Wear: <b>रु.100</b><br>
               Bottom Wear: <b>रु.120</b><br>
               Woolen: <b>रु.150</b>
            </p>
            <a href="book.php?service=1" class="btn">Book Now</a>
         </div>
      </div>

      <!-- DRY CLEAN -->
      <div class="box">
         <div class="image">
            <img src="images/dry_clean.jpg">
         </div>
         <div class="content">
            <h3>Dry Cleaning</h3>
            <p>
               Top Wear: <b>रु.120</b><br>
               Bottom Wear: <b>रु.200</b><br>
               Woolen: <b>रु.300</b>
            </p>
            <a href="book.php?service=2" class="btn">Book Now</a>
         </div>
      </div>

      <!-- STAIN REMOVAL -->
      <div class="box">
         <div class="image">
            <img src="images/stain_remove.jpg">
         </div>
         <div class="content">
            <h3>Stain Removal</h3>
            <p>
               Top Wear: <b>रु.80</b><br>
               Bottom Wear: <b>रु.135</b><br>
               Woolen: <b>रु.200</b>
            </p>
            <a href="book.php?service=3" class="btn">Book Now</a>
         </div>
      </div>

   </div>
</section>

<!-- OFFER -->
<section class="home-offer">
   <div class="content">
      <h3>Why Choose Us?</h3>
      <div class="features-grid">
         <div class="feature-item">
            <i class="fas fa-clock"></i>
            <h4>Quick Service</h4>
            <p>Same day pickup and delivery</p>
         </div>
         <div class="feature-item">
            <i class="fas fa-leaf"></i>
            <h4>Eco-Friendly</h4>
            <p>Environment safe cleaning products</p>
         </div>
         <div class="feature-item">
            <i class="fas fa-shield-alt"></i>
            <h4>Quality Assured</h4>
            <p>100% satisfaction guarantee</p>
         </div>
         <div class="feature-item">
            <i class="fas fa-dollar-sign"></i>
            <h4>Best Prices</h4>
            <p>Competitive and transparent pricing</p>
         </div>
      </div>
      <a href="book.php" class="btn">Book Session</a>
   </div>
</section>

<!-- FOOTER -->
<?php include 'includes/footer.php'; ?>

<style>
.welcome-message {
   position: fixed;
   top: 0;
   left: 0;
   width: 100%;
   height: 100%;
   display: flex;
   align-items: center;
   justify-content: center;
   z-index: 9999;
   animation: welcomeFadeOut 4s ease-in-out forwards;
}

.welcome-overlay {
   position: absolute;
   top: 0;
   left: 0;
   width: 100%;
   height: 100%;
   background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #667eea 100%);
   background-size: 200% 200%;
   animation: gradientShift 3s ease-in-out infinite;
}

.welcome-content {
   position: relative;
   text-align: center;
   color: white;
   max-width: 500px;
   padding: 3rem 2rem;
   background: rgba(255, 255, 255, 0.1);
   backdrop-filter: blur(20px);
   border-radius: 25px;
   border: 1px solid rgba(255, 255, 255, 0.2);
   box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
   animation: contentSlideIn 1s ease-out;
}

.welcome-icon {
   margin-bottom: 2rem;
}

.profile-circle {
   width: 100px;
   height: 100px;
   background: rgba(255, 255, 255, 0.2);
   border-radius: 50%;
   display: flex;
   align-items: center;
   justify-content: center;
   margin: 0 auto;
   position: relative;
   border: 3px solid rgba(255, 255, 255, 0.3);
   animation: iconPulse 2s ease-in-out infinite;
}

.profile-image {
   width: 90px;
   height: 90px;
   border-radius: 50%;
   object-fit: cover;
   border: 2px solid rgba(255, 255, 255, 0.5);
}

.profile-circle > i {
   font-size: 3rem;
   color: #fff;
}

.sparkle-overlay {
   position: absolute;
   width: 120px;
   height: 120px;
   pointer-events: none;
}

.sparkle-1, .sparkle-2, .sparkle-3 {
   position: absolute;
   color: #fff;
   animation: sparkleFloat 3s ease-in-out infinite;
}

.sparkle-1 {
   top: -5px;
   right: 10px;
   font-size: 1rem;
   animation-delay: 0s;
}

.sparkle-2 {
   bottom: 5px;
   left: -5px;
   font-size: 0.8rem;
   animation-delay: 1s;
}

.sparkle-3 {
   top: 15px;
   left: -10px;
   font-size: 0.6rem;
   animation-delay: 2s;
}

.welcome-text h1 {
   font-size: 2.8rem;
   font-weight: 700;
   margin-bottom: 0.5rem;
   text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3);
   animation: textGlow 2s ease-in-out infinite alternate;
}

.welcome-text h2 {
   font-size: 2rem;
   font-weight: 500;
   margin-bottom: 1rem;
   color: #E8F4FD;
   animation: nameSlide 1s ease-out 0.5s both;
}

.welcome-text p {
   font-size: 1.1rem;
   opacity: 0.9;
   margin-bottom: 2rem;
   animation: textFade 1s ease-out 1s both;
}

.welcome-features {
   display: flex;
   justify-content: space-around;
   flex-wrap: wrap;
   gap: 1rem;
   margin-bottom: 2rem;
}

.welcome-features span {
   display: flex;
   align-items: center;
   gap: 0.5rem;
   font-size: 0.9rem;
   background: rgba(255, 255, 255, 0.15);
   padding: 0.5rem 1rem;
   border-radius: 20px;
   animation: featureFloat 2s ease-in-out infinite;
}

.welcome-features span:nth-child(2) {
   animation-delay: 0.3s;
}

.welcome-features span:nth-child(3) {
   animation-delay: 0.6s;
}

.loading-bar {
   width: 100%;
   height: 4px;
   background: rgba(255, 255, 255, 0.2);
   border-radius: 2px;
   overflow: hidden;
   margin-top: 1rem;
}

.loading-progress {
   height: 100%;
   background: linear-gradient(90deg, #fff, #E8F4FD, #fff);
   border-radius: 2px;
   animation: loadingProgress 3s ease-in-out;
}

@keyframes welcomeFadeOut {
   0% { opacity: 1; }
   85% { opacity: 1; }
   100% { opacity: 0; visibility: hidden; }
}

@keyframes gradientShift {
   0% { background-position: 0% 50%; }
   50% { background-position: 100% 50%; }
   100% { background-position: 0% 50%; }
}

@keyframes contentSlideIn {
   from {
      opacity: 0;
      transform: translateY(50px) scale(0.9);
   }
   to {
      opacity: 1;
      transform: translateY(0) scale(1);
   }
}

@keyframes iconPulse {
   0%, 100% { transform: scale(1); }
   50% { transform: scale(1.1); }
}

@keyframes sparkleFloat {
   0%, 100% {
      opacity: 0.7;
      transform: translateY(0) rotate(0deg);
   }
   50% {
      opacity: 1;
      transform: translateY(-10px) rotate(180deg);
   }
}

@keyframes textGlow {
   from { text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3); }
   to { text-shadow: 2px 2px 20px rgba(255, 255, 255, 0.3); }
}

@keyframes nameSlide {
   from {
      opacity: 0;
      transform: translateX(-30px);
   }
   to {
      opacity: 1;
      transform: translateX(0);
   }
}

@keyframes textFade {
   from { opacity: 0; }
   to { opacity: 0.9; }
}

@keyframes featureFloat {
   0%, 100% { transform: translateY(0); }
   50% { transform: translateY(-5px); }
}

@keyframes loadingProgress {
   from { width: 0%; }
   to { width: 100%; }
}

@media (max-width: 768px) {
   .welcome-content {
      margin: 1rem;
      padding: 2rem 1.5rem;
   }
   
   .welcome-text h1 {
      font-size: 2.2rem;
   }
   
   .welcome-text h2 {
      font-size: 1.6rem;
   }
   
   .welcome-features {
      flex-direction: column;
      align-items: center;
   }
}
</style>

<style>
/* Stats Section */
.stats-section {
   background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
   padding: 6rem 5%;
   color: white;
}

.stats-container {
   display: grid;
   grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
   gap: 3rem;
   max-width: 1200px;
   margin: 0 auto;
}

.stat-item {
   text-align: center;
   padding: 2rem;
   background: rgba(255, 255, 255, 0.1);
   border-radius: 15px;
   backdrop-filter: blur(10px);
   transition: transform 0.3s ease;
}

.stat-item:hover {
   transform: translateY(-10px);
}

.stat-number {
   font-size: 4rem;
   font-weight: 700;
   margin-bottom: 1rem;
   color: #fff;
}

.stat-label {
   font-size: 1.6rem;
   opacity: 0.9;
}

/* Features Grid */
.features-grid {
   display: grid;
   grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
   gap: 3rem;
   margin: 4rem 0;
}

.feature-item {
   text-align: center;
   padding: 3rem 2rem;
   background: white;
   border-radius: 15px;
   box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
   transition: transform 0.3s ease;
}

.feature-item:hover {
   transform: translateY(-10px);
}

.feature-item i {
   font-size: 4rem;
   color: #667eea;
   margin-bottom: 2rem;
}

.feature-item h4 {
   font-size: 2rem;
   color: #333;
   margin-bottom: 1rem;
}

.feature-item p {
   font-size: 1.4rem;
   color: #666;
}

/* Enhanced Swiper Slides */
.home .slide {
   position: relative;
}

.home .slide::before {
   content: '';
   position: absolute;
   top: 0;
   left: 0;
   width: 100%;
   height: 100%;
   background: rgba(0, 0, 0, 0.3);
   z-index: 1;
}

.home .slide .content {
   position: relative;
   z-index: 2;
   background: none;
   padding: 2rem;
   max-width: 60rem;
   margin: 0 auto;
   text-align: center;
}

.home .slide .content span {
   font-size: 2.2rem;
   color: #fff;
   font-weight: 500;
   text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
   display: block;
   margin-bottom: 1rem;
}

.home .slide .content h3 {
   color: #fff;
   text-shadow: 3px 3px 12px rgba(0, 0, 0, 0.8);
   font-weight: 800;
   line-height: 1.2;
   margin-bottom: 1.5rem;
}

.home .slide .content p {
   font-size: 1.8rem;
   margin-bottom: 2.5rem;
   color: #fff;
   opacity: 0.95;
   line-height: 1.6;
   text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
   font-weight: 400;
}

.home .slide .content .btn {
   background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
   color: white;
   padding: 1.5rem 3rem;
   border-radius: 8px;
   font-size: 1.7rem;
   font-weight: 600;
   box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
   transition: all 0.3s ease;
   border: none;
}

.home .slide .content .btn:hover {
   transform: translateY(-3px);
   box-shadow: 0 12px 35px rgba(102, 126, 234, 0.6);
   background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
}

/* Enhanced Swiper */
.home .swiper-pagination {
   bottom: 2rem;
   z-index: 10;
}

.home .swiper-pagination-bullet {
   width: 12px;
   height: 12px;
   background: rgba(255, 255, 255, 0.5);
   opacity: 1;
   transition: all 0.3s ease;
}

.home .swiper-pagination-bullet-active {
   background: white;
   transform: scale(1.3);
   box-shadow: 0 0 15px rgba(255, 255, 255, 0.8);
}

@media (max-width: 768px) {
   .stats-container {
      grid-template-columns: repeat(2, 1fr);
      gap: 2rem;
   }
   
   .features-grid {
      grid-template-columns: 1fr;
      gap: 2rem;
   }
   
   .stat-number {
      font-size: 3rem;
   }
   
   .home .slide .content {
      padding: 2.5rem 2rem;
      max-width: 90%;
   }
   
   .home .slide .content p {
      font-size: 1.4rem;
   }
   
   .home .slide .content .btn {
      padding: 1.2rem 2.5rem;
      font-size: 1.5rem;
   }
}
</style>

<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<script>
// Enhanced Swiper with autoplay and effects
var swiper = new Swiper('.home-slider', {
   loop: true,
   autoplay: {
      delay: 4000,
      disableOnInteraction: false,
   },
   effect: 'fade',
   fadeEffect: {
      crossFade: true
   },
   speed: 1000,
   pagination: {
      el: '.swiper-pagination',
      clickable: true,
   },

});

// Animated Counter
function animateCounter() {
   const counters = document.querySelectorAll('.stat-number');
   
   counters.forEach(counter => {
      const target = parseInt(counter.getAttribute('data-target'));
      const increment = target / 100;
      let current = 0;
      
      const updateCounter = () => {
         if (current < target) {
            current += increment;
            counter.textContent = Math.ceil(current);
            setTimeout(updateCounter, 20);
         } else {
            counter.textContent = target;
         }
      };
      
      updateCounter();
   });
}

// Trigger counter animation when stats section is visible
const observer = new IntersectionObserver((entries) => {
   entries.forEach(entry => {
      if (entry.isIntersecting) {
         animateCounter();
         observer.unobserve(entry.target);
      }
   });
});

const statsSection = document.querySelector('.stats-section');
if (statsSection) {
   observer.observe(statsSection);
}
</script>
<script src="js/script.js"></script>

<script>
// Hide welcome message after 4 seconds
setTimeout(function() {
   const welcomeMsg = document.getElementById('welcomeMessage');
   if (welcomeMsg) {
      welcomeMsg.style.display = 'none';
   }
}, 4000);
</script>

</body>
</html>
