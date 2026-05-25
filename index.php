<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>LMS Homepage | Laundry Management System</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }
    body {
      background-color: #f5f8fa;
      color: #333;
      overflow-x: hidden;
    }
    a {
      text-decoration: none;
      transition: 0.3s;
    }

    header {
      position: fixed;
      top: 0;
      width: 100%;
      background: white;
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(10px);
      box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
      z-index: 1000;
      transition: background 0.3s ease;
    }
    .nav-container {
      position: relative;
      max-width: 1200px;
      margin: auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 15px 30px;
    }
    .logo {
      font-size: 22px;
      font-weight: bold;
      color: #667eea;
    }
    
    #menu-btn {
      font-size: 24px;
      cursor: pointer;
      color: #333;
      display: none; 
      z-index: 1001; 
    }
    #menu-btn.fa-times {
      transform: rotate(180deg);
    }
    
    nav {
      display: flex; 
      align-items: center;
    }
    nav.active {
      clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%);
    }
    nav a.active-link {
      color: #667eea;
      font-weight: 600;
    }
    nav a[href="admin/index.php"] {
      color: #333;
      font-weight: 500;
    }
    nav a[href="admin/index.php"]:hover {
      color: #667eea;
    }
    nav a {
      margin-left: 25px;
      color: #333;
      font-weight: 500;
      position: relative;
    }
    nav a:hover {
      color: #667eea;
    }
    nav a::after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      bottom: -5px;
      left: 0;
      background-color: #667eea;
      transition: width 0.3s ease;
    }
    nav a:hover::after {
      width: 100%;
    }

    /* ========== Banner (Swiper Slider) ========== */
    .swiper {
      width: 100%;
      height: 90vh;
      margin-top: 70px;
    }
    .swiper-slide {
      position: relative;
      color: white;
      text-align: center;
      background-size: cover;
      background-position: center;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
    }
    .swiper-slide::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.2);
    }
    .slide-content {
      position: relative;
      z-index: 2;
      text-align: center;
      max-width: 800px;
      margin: 0 auto;
      padding: 3rem 2rem;
      background: rgba(0, 0, 0, 0.4);
      border-radius: 15px;
      backdrop-filter: blur(5px);
    }
    .slide-content h1 {
      font-size: 3.5rem;
      margin-bottom: 1.5rem;
      font-weight: 800;
      text-shadow: 3px 3px 10px rgba(0, 0, 0, 1);
      color: #ffffff;
      line-height: 1.1;
    }
    .slide-content p {
      font-size: 1.3rem;
      margin-bottom: 2rem;
      line-height: 1.6;
      text-shadow: 2px 2px 6px rgba(0, 0, 0, 1);
      color: #ffffff;
      opacity: 0.95;
    }
    .slide-content .btn-started {
      display: inline-block;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: #ffffff;
      padding: 16px 36px;
      border-radius: 8px;
      font-size: 1.1rem;
      font-weight: 600;
      text-decoration: none;
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
      transition: all 0.3s ease;
      text-shadow: none;
      border: 2px solid #667eea;
    }
    .slide-content .btn-started:hover {
      transform: translateY(-3px);
      background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
      border-color: #764ba2;
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.7);
    }
    .bannerIcons {
      margin-top: 25px;
    }
    .bannerIcons i {
      margin: 0 15px;
      font-size: 30px;
      cursor: pointer;
      transition: transform 0.3s, color 0.3s;
    }
    .bannerIcons i:hover {
      transform: scale(1.2);
      color: #00d4ff;
    }

    /* ========== Features ========== */
    .homepageContainer {
      max-width: 1200px;
      margin: auto;
      padding: 80px 20px;
    }
    .homepageFeatures {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 25px;
    }
    .homepageFeature {
      flex: 1 1 300px;
      background: white;
      border-radius: 12px;
      text-align: center;
      padding: 2rem;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border: 1px solid #e9ecef;
    }
    .homepageFeature:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 30px rgba(102, 126, 234, 0.15);
    }
    .featureIcon {
      font-size: 3rem;
      color: #667eea;
      margin-bottom: 1rem;
    }
    .featureTitle {
      color: #333;
      margin-bottom: 0.8rem;
      font-size: 1.3rem;
      font-weight: 600;
    }
    .featureDescription {
      color: #666;
      font-size: 0.95rem;
      line-height: 1.5;
    }

    /* ========== Services Section ========== */
    .services-section {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      padding: 30px 20px;
    }
    .section-title {
      text-align: center;
      font-size: 2.5rem;
      color: #333;
      margin-bottom: 3rem;
      font-weight: 700;
    }
    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 2rem;
      max-width: 1200px;
      margin: 0 auto;
    }
    .service-card {
      background: white;
      padding: 2.5rem 2rem;
      border-radius: 15px;
      text-align: center;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
      border: 1px solid #e9ecef;
    }
    .service-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 35px rgba(102, 126, 234, 0.15);
    }
    .service-icon {
      font-size: 3rem;
      color: #667eea;
      margin-bottom: 1.5rem;
    }
    .service-card h3 {
      font-size: 1.4rem;
      color: #333;
      margin-bottom: 1rem;
      font-weight: 600;
    }
    .service-card p {
      color: #666;
      line-height: 1.6;
    }

    /* ========== Statistics Section ========== */
    .stats-section {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      padding: 30px 20px;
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

    /* ========== Notification / Subscribe Section ========== */
    .homepageNotified {
      background-color: #ffffff;
      padding: 70px 20px;
    }
    .homepageNotifiedContainer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 40px;
      max-width: 1200px;
      margin: auto;
    }
    .emailForm {
      flex: 1;
      min-width: 300px;
    }
    .emailForm h3 {
      color: #667eea;
      font-size: 24px;
      margin-bottom: 15px;
    }
    .formContainer {
      display: flex;
      margin-top: 15px;
    }
    .formContainer input {
      padding: 12px;
      border: 1px solid #dee2e6;
      border-radius: 8px 0 0 8px;
      flex: 1;
      transition: border-color 0.3s ease;
    }
    .formContainer input:focus {
      outline: none;
      border-color: #667eea;
    }
    .formContainer button {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      color: white;
      padding: 12px 25px;
      border-radius: 0 8px 8px 0;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    .formContainer button:hover {
      background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    }
    .video img {
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
      width: 500px;
      max-width: 100%;
    }

    /* ========== Footer ========== */
    footer {
      background-color: #0d1b2a;
      color: white;
      text-align: center;
      padding: 30px 20px;
      margin-top: 40px;
    }
    footer .links {
      margin-bottom: 15px;
    }
    footer .links a {
      margin: 0 15px;
      color: #adb5bd;
      font-weight: 500;
    }
    footer .links a:hover {
      text-decoration: underline;
    }
    .footer-icons i {
      margin: 0 10px;
      font-size: 22px;
      cursor: pointer;
      transition: transform 0.3s;
    }
    .footer-icons i:hover {
      transform: scale(1.2);
    }

    /* ========== Popups ========== */
    .popup {
      display: none;
      position: fixed;
      left: 50%;
      top: 50%;
      transform: translate(-50%, -50%);
      background-color: white;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
      padding: 25px;
      border-radius: 12px;
      width: 90%;
      max-width: 500px;
      z-index: 1000;
      animation: popupFade 0.3s ease;
    }
    @keyframes popupFade {
      from { opacity: 0; transform: translate(-50%, -60%); }
      to { opacity: 1; transform: translate(-50%, -50%); }
    }
    .popup-overlay {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
      z-index: 999;
    }
    .close-btn {
      cursor: pointer;
      color: red;
      font-weight: bold;
      float: right;
      font-size: 18px;
    }

    /* ========== Responsive ========== */
    @media (max-width: 768px) {
      .nav-container {
        flex-direction: column;
        align-items: flex-start;
      }
      nav a {
        display: inline-block;
        margin: 8px 10px;
      }
      .slide-content {
        padding: 1.5rem;
      }
      .slide-content h1 {
        font-size: 2.2rem;
      }
      .slide-content p {
        font-size: 1rem;
      }
      .homepageFeatures {
        flex-direction: column;
        align-items: center;
      }
      .homepageFeature {
        margin-bottom: 2rem;
      }
      .homepageNotifiedContainer {
        flex-direction: column;
        text-align: center;
      }

html {
  scroll-behavior: smooth;
}

    /* Responsive adjustments for header */
    @media (max-width: 768px) {
      .nav-container {
        flex-direction: row; /* Keep logo and menu-btn on one line */
        justify-content: space-between;
        align-items: center;
      }
      #menu-btn {
        display: block; /* Show hamburger on mobile */
      }
      nav {
        position: absolute;
        top: 100%; /* Position below the header */
        left: 0;
        right: 0;
        background: rgba(255, 255, 255, 0.95);
        border-top: 1px solid #eee;
        flex-direction: column;
        align-items: center;
        padding: 15px 0;
        clip-path: polygon(0 0, 100% 0, 100% 0, 0 0); /* Hidden by default */
        transition: clip-path 0.3s ease-in-out;
      }
      nav.active {
        clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%); /* Show menu */
      }
      nav a {
        margin: 10px 0; /* Stack links vertically */
      }
    }

    /* Ensure swiper slide images are clear and sharp */
    .swiper-slide {
      filter: none !important;
      background-size: cover !important;
      background-position: center !important;
      background-repeat: no-repeat !important;
      image-rendering: -webkit-optimize-contrast !important;
      image-rendering: crisp-edges !important;
    }
    
    .swiper-slide img {
      filter: none !important;
      image-rendering: -webkit-optimize-contrast !important;
      image-rendering: crisp-edges !important;
    }

    }
  </style>
</head>
<body>
  <!-- Header -->
  <header>
    <div class="nav-container">
      <div class="logo">Laundry Management System</div>
      <nav id="navbar">
        <a href="index.php">Home</a>
        <a href="login.php">Login</a>
        <a href="signup.php">Signup</a>
        <a href="admin/index.php">Admin</a>
        <a href="javascript:void(0);" onclick="openPopup('contactPopup')">Contact</a>
      </nav>
      <div id="menu-btn" class="fas fa-bars"></div>
    </div>
  </header>

  <!-- Swiper Banner -->
  <!-- Swiper Banner -->
<div class="swiper mySwiper">
  <div class="swiper-wrapper">
    <!-- Slide 1 -->
    <div class="swiper-slide" style="background-image: url('images/five.jpg');">
      <div class="slide-content">
        <h1>Welcome to LMS</h1>
        <p>Manage your laundry business effortlessly with smart tools and automation.</p>
        <a href="login.php" class="btn-started">Get Started</a>
      </div>
    </div>

    <!-- Slide 2 -->
    <div class="swiper-slide" style="background-image: url('images/aaaab.jpg');">
      <div class="slide-content">
        <h1>Track Every Step</h1>
        <p>From washing to delivery, keep your services organized and efficient.</p>
        <a href="signup.php" class="btn-started">Join Now</a>
      </div>
    </div>

    <!-- Slide 3 -->
    <div class="swiper-slide" style="background-image: url('images/home-slide-3.jpg');">
      <div class="slide-content">
        <h1>Smart & Modern Design</h1>
        <p>Clean interface, real-time updates, and accessible from anywhere.</p>
        <a href="javascript:void(0);" onclick="openPopup('contactPopup')" class="btn-started">Contact</a>
      </div>
    </div>
  </div>

  <div class="swiper-pagination"></div>
</div>


  <!-- Features -->
  <div class="homepageContainer">
    <div class="homepageFeatures">
      <div class="homepageFeature">
        <span class="featureIcon"><i class="fa-solid fa-cog"></i></span>
        <h3 class="featureTitle">Smart Management</h3>
        <p class="featureDescription">Track washing, drying, and delivery effortlessly with our system.</p>
      </div>
      <div class="homepageFeature">
        <span class="featureIcon"><i class="fa-solid fa-star"></i></span>
        <h3 class="featureTitle">Modern Interface</h3>
        <p class="featureDescription">Clean, user-friendly interface for easy operations.</p>
      </div>
      <div class="homepageFeature">
        <span class="featureIcon"><i class="fa-solid fa-globe"></i></span>
        <h3 class="featureTitle">Online Access</h3>
        <p class="featureDescription">Manage your laundry business from anywhere, anytime.</p>
      </div>
      <div class="homepageFeature">
        <span class="featureIcon"><i class="fa-solid fa-shield-alt"></i></span>
        <h3 class="featureTitle">Secure & Reliable</h3>
        <p class="featureDescription">Your data is protected with advanced security measures.</p>
      </div>
      <div class="homepageFeature">
        <span class="featureIcon"><i class="fa-solid fa-clock"></i></span>
        <h3 class="featureTitle">24/7 Support</h3>
        <p class="featureDescription">Round-the-clock customer support for all your needs.</p>
      </div>
      <div class="homepageFeature">
        <span class="featureIcon"><i class="fa-solid fa-mobile-alt"></i></span>
        <h3 class="featureTitle">Mobile Friendly</h3>
        <p class="featureDescription">Access your dashboard from any device, anywhere.</p>
      </div>
    </div>
  </div>

  <!-- Services Section -->
  <div class="services-section">
    <div class="homepageContainer">
      <h2 class="section-title">Our Services</h2>
      <div class="services-grid">
        <div class="service-card">
          <div class="service-icon"><i class="fas fa-tshirt"></i></div>
          <h3>Washing & Cleaning</h3>
          <p>Professional washing and cleaning services for all types of garments.</p>
        </div>
        <div class="service-card">
          <div class="service-icon"><i class="fas fa-wind"></i></div>
          <h3>Dry Cleaning</h3>
          <p>Specialized dry cleaning for delicate fabrics and formal wear.</p>
        </div>
        <div class="service-card">
          <div class="service-icon"><i class="fas fa-fire"></i></div>
          <h3>Ironing & Pressing</h3>
          <p>Expert ironing and pressing to keep your clothes crisp and neat.</p>
        </div>
        <div class="service-card">
          <div class="service-icon"><i class="fas fa-truck"></i></div>
          <h3>Pickup & Delivery</h3>
          <p>Convenient pickup and delivery service right to your doorstep.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Statistics Section -->
  <div class="stats-section">
    <div class="stats-container">
      <div class="stat-item">
        <div class="stat-number" data-target="500">0</div>
        <div class="stat-label">Happy Customers</div>
      </div>
      <div class="stat-item">
        <div class="stat-number" data-target="1200">0</div>
        <div class="stat-label">Orders Completed</div>
      </div>
      <div class="stat-item">
        <div class="stat-number" data-target="24">0</div>
        <div class="stat-label">Hours Service</div>
      </div>
      <div class="stat-item">
        <div class="stat-number" data-target="99">0</div>
        <div class="stat-label">Satisfaction Rate</div>
      </div>
    </div>
  </div>

  <!-- Notification Section -->
  <div class="homepageNotified">
    <div class="homepageNotifiedContainer">
      <div class="emailForm">
        <h3>Stay Updated with LMS</h3>
        <p>Subscribe for the latest updates and features!</p>
        <div class="formContainer">
          <input type="text" placeholder="Enter your email" />
          <button>Notify Me</button>
        </div>
      </div>
      <div class="video">
        <img src="images/img-2.jpg" alt="Laundry" />
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <div class="links">
      <a href="#">Home</a>
      <a href="#">Services</a>
      <a href="#">Pricing</a>
      <a href="#">Gallery</a>
      <a href="#">Privacy</a>
    </div>
    <div class="footer-icons">
      <i class="fab fa-facebook"></i>
      <i class="fab fa-instagram"></i>
      <i class="fab fa-twitter"></i>
      <i class="fab fa-whatsapp"></i>
    </div>
    <p style="margin-top:20px; color: #6c757d;">© 2025 Laundry Management System | All Rights Reserved</p>
  </footer>

  <!-- Popups -->
  <div id="popup-overlay" class="popup-overlay" onclick="closePopup()"></div>
  <div id="contactPopup" class="popup">
    <span class="close-btn" onclick="closePopup()">×</span>
    <h2>📞 Contact Us</h2>
    <div style="text-align: left; margin: 20px 0;">
      <p style="margin: 15px 0; font-size: 16px;"><i class="fas fa-phone" style="color: #667eea; margin-right: 10px;"></i><strong>Call:</strong> 9861489382</p>
      <p style="margin: 15px 0; font-size: 16px;"><i class="fas fa-envelope" style="color: #667eea; margin-right: 10px;"></i><strong>Email:</strong> theuncalled48@gmail.com</p>
      <p style="margin: 15px 0; font-size: 16px;"><i class="fas fa-map-marker-alt" style="color: #667eea; margin-right: 10px;"></i><strong>Address:</strong> Kathmandu, Nepal</p>
      <p style="margin: 15px 0; font-size: 16px;"><i class="fas fa-clock" style="color: #667eea; margin-right: 10px;"></i><strong>Hours:</strong> 24/7 Service Available</p>
    </div>
    <div style="text-align: center; margin-top: 25px;">
      <a href="tel:9861489382" style="background: #667eea; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; margin: 5px;">📞 Call Now</a>
      <a href="mailto:theuncalled48@gmail.com" style="background: #28a745; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; margin: 5px;">✉️ Email Us</a>
    </div>
  </div>

  <!-- Swiper JS -->
  <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
  <script>
    var swiper = new Swiper(".mySwiper", {
      loop: true,
      pagination: { el: ".swiper-pagination", clickable: true },
      autoplay: { delay: 4000, disableOnInteraction: false },
      effect: "fade",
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

    function openPopup(id) {
      document.getElementById(id).style.display = 'block';
      document.getElementById('popup-overlay').style.display = 'block';
    }
    
    // Toggle mobile menu
    document.getElementById('menu-btn').onclick = () => {
      document.getElementById('navbar').classList.toggle('active');
      document.getElementById('menu-btn').classList.toggle('fa-times');
    };

    // Highlight active link
    document.addEventListener('DOMContentLoaded', () => {
      const currentPath = window.location.pathname.split('/').pop();
      const navLinks = document.querySelectorAll('#navbar a');
      navLinks.forEach(link => {
        const linkPath = link.getAttribute('href').split('/').pop();
        if (linkPath === currentPath || (currentPath === '' && linkPath === 'index.php')) {
          link.classList.add('active-link');
        }
      });
    });

    function closePopup() {
      document.querySelectorAll('.popup').forEach(p => p.style.display = 'none');
      document.getElementById('popup-overlay').style.display = 'none';
    }
  </script>
</body>
</html>
