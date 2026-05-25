<section class="header">
   <a href="home.php" class="logo">Laundry Management System</a>
   <nav class="navbar">
      <a href="home.php" class="nav-link">Dashboard</a>
      <a href="my-bookings.php" class="nav-link">My Bookings</a>
      <a href="profile.php" class="nav-link">Profile</a>
      <a href="package.php" class="nav-link">Package</a>
      <a href="book.php" class="nav-link">Book Now</a>
      <a href="about.php" class="nav-link">About</a>
      <a href="logout.php" class="nav-link logout">Log Out</a>
   </nav>
   <div id="menu-btn" class="fas fa-bars"></div>
</section>

<style>
.nav-link {
   position: relative;
   transition: all 0.3s ease;
}

.nav-link.active {
   opacity: 1 !important;
   font-weight: 600;
   background: rgba(255,255,255,0.2);
   padding: 0.5rem 1rem;
   border-radius: 8px;
}

.nav-link:hover {
   transform: translateY(-2px);
}

.nav-link.logout:hover {
   background: rgba(231, 76, 60, 0.3) !important;
}
</style>

<script>
// Set active navigation link
document.addEventListener('DOMContentLoaded', function() {
   const currentPage = window.location.pathname.split('/').pop() || 'home.php';
   const navLinks = document.querySelectorAll('.nav-link');
   
   navLinks.forEach(link => {
      const href = link.getAttribute('href');
      if (href === currentPage || (currentPage === '' && href === 'home.php')) {
         link.classList.add('active');
      }
   });
});
</script>