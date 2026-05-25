<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Update Status</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" integrity="sha256-yUoNxsvX+Vo8Trj3lZ/Y5ZBf8HlBFsB6Xwm7rH75/9E=" crossorigin="anonymous" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous">
   <link rel="stylesheet" href="../css/style.css">
   <link rel="stylesheet" href="admin-status.css">
</head>
<body>
<?php
session_start();

// Check authentication
if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

// Database connection
include '../includes/connect.php';

// Get order_id from POST data with validation
$order_id = 0;
if (isset($_POST['order_id'])) {
   $order_id = filter_var($_POST['order_id'], FILTER_VALIDATE_INT);
   if ($order_id === false || $order_id <= 0) {
       $order_id = 0;
   }
}

// Fetch order details for this order_id using prepared statement
$order_details = array();
if ($order_id > 0) {
   try {
       $stmt = $conn->prepare("SELECT o.*, c.name as client_name, s.name as service_name FROM orders o JOIN clients c ON o.client_id = c.id JOIN services s ON o.service_id = s.id WHERE o.id = ?");
       $stmt->execute([$order_id]);
       $order_details = $stmt->fetch(PDO::FETCH_ASSOC);
   } catch (PDOException $e) {
       error_log('Database error: ' . $e->getMessage());
       $order_details = array();
   }
}
?>

<section class="header">
   <a href="dashboard.php" class="logo">Laundry Management System</a>
   <nav class="navbar">
      <a href="dashboard.php">Dashboard</a>
      <a href="../logout.php">Log Out</a>
   </nav>
   <div id="menu-btn" class="fas fa-bars"></div>
</section>

<section class="booking">
   <h1 class="heading-title">Update Order Status</h1>

   <div class="status-container">
      <?php if (!empty($order_details)): ?>
         <div class="status-info">
            <h3>Order Details:</h3>
            <p><strong>Customer:</strong> <?php echo htmlspecialchars($order_details['client_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Service Type:</strong> <?php echo htmlspecialchars(ucfirst($order_details['service_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Pickup Date:</strong> <?php echo htmlspecialchars($order_details['pickup_date'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Current Status:</strong> 
               <?php 
               $status = $order_details['status'] ?? 'Order Received';
               echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8');
               ?>
            </p>
         </div>

         <form action="post_status.php" method="post" class="status-form">
            <?php
            // Generate CSRF token
            if (!isset($_SESSION['csrf_token'])) {
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            }
            ?>
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order_id, ENT_QUOTES, 'UTF-8'); ?>">
            
            <div class="flex">
               <div class="inputBox">
                  <span>Update Status:</span>
                  <select name="statusType" class="box drp_btn" required>
                     <?php
                     $statuses = ['Order Received', 'In Progress', 'Ready for Pickup', 'Completed', 'Cancelled'];
                     $current_status = $order_details['status'] ?? 'Order Received';
                     foreach ($statuses as $status) {
                         $selected = ($current_status === $status) ? 'selected' : '';
                         echo '<option value="' . htmlspecialchars($status, ENT_QUOTES, 'UTF-8') . '" ' . $selected . '>' . htmlspecialchars($status, ENT_QUOTES, 'UTF-8') . '</option>';
                     }
                     ?>
                  </select>
               </div>
            </div>
            
            <div class="inputBox">
               <span>Additional Notes (Optional):</span>
               <textarea name="notes" placeholder="Add any additional notes here" class="box" rows="3" maxlength="500"><?php echo htmlspecialchars($order_details['admin_notes'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>
            
            <center>
               <input type="submit" value="Update Status" class="btn" name="send_status">
            </center>
         </form>
      <?php else: ?>
         <div class="status-info">
            <p>No order found with the provided ID.</p>
            <a href="dashboard.php" class="btn">Return to Dashboard</a>
         </div>
      <?php endif; ?>
   </div>
</section>

<section class="footer">
   <div class="box-container">
      <div class="box">
         <h3>Quick Links</h3>
         <a href="../home.php"> <i class="fas fa-angle-right"></i> Home</a>
         <a href="../about.php"> <i class="fas fa-angle-right"></i> About</a>
         <a href="../package.php"> <i class="fas fa-angle-right"></i> Package</a>
         <a href="../book.php"> <i class="fas fa-angle-right"></i> Book</a>
      </div>

      <div class="box">
         <h3>HelpDesk</h3>
         <a href="../about.php"> <i class="fas fa-angle-right"></i> About us</a>
         <a href="https://en.wikipedia.org/wiki/Privacy_policy"> <i class="fas fa-angle-right"></i> Privacy policy</a>
         <a href="../terms.php"> <i class="fas fa-angle-right"></i> Terms of use</a>
      </div>

      <div class="box">
         <h3>Contact Us</h3>
         <a href="../contact.php"> <i class="fas fa-phone"></i> Dibash Giri </a>
         <a> <i class="fas fa-envelope"></i> laundrymanagement@gmail.com </a>
         <a> <i class="fas fa-map"></i> Nagarjun, Kathmandu</a>
      </div>

      <div class="box">
         <h3>Social Media Handles</h3>
         <a href="https://www.facebook.com"> <i class="fab fa-facebook-f"></i> Facebook </a>
         <a href="https://www.twitter.com"> <i class="fab fa-twitter"></i> Twitter </a>
         <a href="https://www.instagram.com"> <i class="fab fa-instagram"></i> Instagram </a>
      </div>
   </div>

   <div class="credit">All rights reserved!</div>
</section>

<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js" integrity="sha256-zSwVYXyqtWeUVNGHdZ40b0kTHc7sAp7ppwkWExMZpjM=" crossorigin="anonymous"></script>
<script src="../js/script.js"></script>
</body>
</html>