<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    if (!session_start()) {
        error_log('Failed to start session');
        die('Session initialization failed');
    }
}

// Check authentication first
if (!isset($_SESSION['admin_id'])) {
    if (!headers_sent()) {
        header('Location: index.php');
    } else {
        echo '<script>window.location.href="index.php";</script>';
    }
    exit();
}

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

try {
    include '../includes/connect.php';
} catch (Exception $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    die('Database connection error');
}

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    try {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    } catch (Exception $e) {
        error_log('Failed to generate CSRF token: ' . $e->getMessage());
        $_SESSION['csrf_token'] = md5(uniqid(mt_rand(), true));
    }
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        header('Location: dashboard.php?error=' . urlencode('Invalid request'));
        exit;
    }
    
    $order_id = filter_var($_POST['order_id'] ?? 0, FILTER_VALIDATE_INT);
    $new_status = trim($_POST['status'] ?? '');
    $admin_notes = trim($_POST['admin_notes'] ?? '');
    
    // Validate inputs
    $valid_statuses = ['Order Received', 'Processing', 'Cleaning', 'Ready for Pickup', 'Completed', 'Cancelled'];
    
    if ($order_id === false || $order_id <= 0) {
        header('Location: dashboard.php?error=' . urlencode('Invalid order ID'));
        exit;
    }
    
    if (!in_array($new_status, $valid_statuses)) {
        header('Location: dashboard.php?error=' . urlencode('Invalid status'));
        exit;
    }
    
    // Limit notes length
    if (strlen($admin_notes) > 500) {
        $admin_notes = substr($admin_notes, 0, 500);
    }
    
    try {
        $update_stmt = $conn->prepare("UPDATE orders SET status = ?, admin_notes = ? WHERE id = ?");
        if ($update_stmt->execute([$new_status, $admin_notes, $order_id])) {
            header('Location: dashboard.php?message=' . urlencode('Status updated successfully'));
        } else {
            header('Location: dashboard.php?error=' . urlencode('Failed to update status'));
        }
    } catch (PDOException $e) {
        error_log('Database error: ' . $e->getMessage());
        header('Location: dashboard.php?error=' . urlencode('Database error occurred'));
    }
    exit;
}
?>
<!DOCTYPE html><html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Administrator Details</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" integrity="sha256-yUoNxsvX+Vo8Trj3lZ/Y5ZBf8HlBFsB6Xwm7rH75/9E=" crossorigin="anonymous" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous">
   <link rel="stylesheet" href="../css/style.css">
   <link rel="stylesheet" href="dashboard.css">
</head>
<body>
<section class="header">
   <a href="dashboard.php" class="logo">Admin Panel</a>
   <nav class="navbar">
      <a href="dashboard.php" class="active">Bookings</a>
      <a href="manage-users.php">Users</a>
      <a href="manage-services.php">Services</a>
      <a href="../logout.php">Log Out</a>
   </nav>
   <div id="menu-btn" class="fas fa-bars"></div>
</section>

<section class="packages">
   <div class="heading" style="background:url(../images/aadminn.jpg) no-repeat">
      <h1>Administrator Page</h1>
   </div>

   <div class="requests-container">
      <!-- Search Form -->
      <div class="search-form-container">
         <form action="dashboard.php" method="GET" class="search-form">
            <input type="text" name="search_name" placeholder="Search by client name..." value="<?php echo isset($_GET['search_name']) ? htmlspecialchars($_GET['search_name']) : ''; ?>">
            <button type="submit" class="btn">Search</button>
         </form>
      </div>

      <h2 style="text-transform: none;">
         <?php
         // Display messages
         if (isset($_GET['message'])) {
            echo '<div class="message success">' . htmlspecialchars($_GET['message']) . '</div>';
         }
         if (isset($_GET['error'])) {
            echo '<div class="message error">' . htmlspecialchars($_GET['error']) . '</div>';
         }
         echo'<h1>Laundry Requests:</h1>';

         $search_name = $_GET['search_name'] ?? '';
         $orders = [];

         try {
             $sql = "
                SELECT o.*, c.name as client_name, c.email, c.phone, c.address, c.profile_picture, s.name as service_name 
                FROM orders o 
                JOIN clients c ON o.client_id = c.id 
                JOIN services s ON o.service_id = s.id 
             ";
             $params = [];

             if (!empty($search_name)) {
                $sql .= " WHERE c.name LIKE ?";
                $params[] = "%" . $search_name . "%";
             }

             $sql .= " ORDER BY o.created_at DESC";
             $orders_stmt = $conn->prepare($sql);
             $orders_stmt->execute($params);
             $orders = $orders_stmt->fetchAll(PDO::FETCH_ASSOC);
         } catch (PDOException $e) {
             error_log('Database error: ' . $e->getMessage());
             $orders = [];
         }

         $possible_statuses = ['Order Received', 'Processing', 'Cleaning', 'Ready for Pickup', 'Completed', 'Cancelled'];

         if (count($orders) > 0) {
            foreach($orders as $row){
               // Determine status class
               $status_class = 'status-received';
               if (isset($row['status'])) {
                  if ($row['status'] == 'In Progress') $status_class = 'status-progress';
                  else if ($row['status'] == 'Ready for Pickup') $status_class = 'status-ready';
                  else if ($row['status'] == 'Completed') $status_class = 'status-completed';
                  else if ($row['status'] == 'Cancelled') $status_class = 'status-cancelled';
               }
         ?>
               <div class="request-card">
                  <div class="request-header">
                     <div style="display: flex; align-items: center; gap: 1rem;">
                        <?php if (!empty($row['profile_picture']) && file_exists('../uploads/profiles/' . $row['profile_picture'])): ?>
                           <img src="../uploads/profiles/<?php echo htmlspecialchars($row['profile_picture']); ?>" alt="Profile" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid #667eea;">
                        <?php else: ?>
                           <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem; font-weight: bold;">
                              <?php echo strtoupper(substr($row["client_name"] ?? 'U', 0, 1)); ?>
                           </div>
                        <?php endif; ?>
                        <h3><?php echo htmlspecialchars($row["client_name"] ?? 'Unknown', ENT_QUOTES, 'UTF-8'); ?></h3>
                     </div>
                     <div class="order-info">
                        <span class="order-date">📅 <?php echo date('M d, Y', strtotime($row["pickup_date"] ?? '')); ?></span>
                        <span class="order-time">🕐 <?php echo date('g:i A', strtotime($row["created_at"] ?? '')); ?></span>
                        <span class="status-badge <?php echo $status_class; ?>">
                           <?php 
                           $status = isset($row['status']) ? $row['status'] : 'Order Received';
                           $icon = '📦';
                           if ($status == 'Processing') $icon = '⚙️';
                           else if ($status == 'Ready for Pickup') $icon = '✅';
                           else if ($status == 'Completed') $icon = '🎉';
                           else if ($status == 'Cancelled') $icon = '❌';
                           echo $icon . ' ' . $status;
                           ?>
                        </span>
                     </div>
                  </div>
                  
                  <div class="request-details">
                     <div class="detail-item">
                        <span class="detail-label">🔧 Service Type</span>
                        <span class="detail-value"><?php echo htmlspecialchars(ucfirst($row["service_name"] ?? ''), ENT_QUOTES, 'UTF-8'); ?></span>
                     </div>
                     <?php
                        // Fetch order items for this order
                        $items_stmt = $conn->prepare("SELECT item_type, quantity FROM order_items WHERE order_id = ?");
                        $items_stmt->execute([$row['id']]);
                        $items_result = $items_stmt->fetchAll(PDO::FETCH_ASSOC);
                        if (count($items_result) > 0) {
                           foreach($items_result as $item_row){
                     ?>
                        <div class="detail-item">
                           <span class="detail-label">👕 <?php echo htmlspecialchars($item_row['item_type']); ?></span>
                           <span class="detail-value"><?php echo htmlspecialchars($item_row['quantity']); ?> items</span>
                        </div>
                     <?php
                           }
                        }
                     ?>
                     <div class="detail-item">
                        <span class="detail-label">💰 Total Amount</span>
                        <span class="detail-value">रु. <?php echo htmlspecialchars(number_format($row["total_amount"] ?? 0, 2), ENT_QUOTES, 'UTF-8'); ?></span>
                     </div>
                     <div class="detail-item">
                        <span class="detail-label">📧 Email</span>
                        <span class="detail-value"><?php echo htmlspecialchars($row["email"] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                     </div>
                     
                     <div class="detail-item">
                        <span class="detail-label">📞 Phone</span>
                        <span class="detail-value"><?php echo htmlspecialchars($row["phone"] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                     </div>
                     
                     <div class="detail-item">
                        <span class="detail-label">📍 Address</span>
                        <span class="detail-value"><?php echo htmlspecialchars($row["address"] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                     </div>
                  </div>
                  
                  <?php if (!empty($row["description"])) { ?>
                     <div class="detail-item" style="grid-column: 1 / -1;">
                        <span class="detail-label">📝 Special Instructions</span>
                        <div class="detail-value"><?php echo htmlspecialchars($row["description"]); ?></div>
                     </div>
                  <?php } ?>
                  
                  <?php if (!empty($row["admin_notes"])) { ?>
                     <div class="detail-item" style="grid-column: 1 / -1; border-left-color: #f59e0b;">
                        <span class="detail-label">🗒️ Admin Notes</span>
                        <div class="detail-value" style="color: #d97706; font-style: italic;"><?php echo htmlspecialchars($row["admin_notes"]); ?></div>
                     </div>
                  <?php } ?>
                  
                  <form method="POST" action="dashboard.php" class="status-update-form">
                      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                      <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?>">
                      <select name="status" required>
                          <?php foreach ($possible_statuses as $status): ?>
                              <option value="<?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>" <?php echo ($row['status'] == $status) ? 'selected' : ''; ?>>
                                  <?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>
                              </option>
                          <?php endforeach; ?>
                      </select>
                      <textarea name="admin_notes" placeholder="Add notes for client..." maxlength="500"><?php echo htmlspecialchars($row['admin_notes'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                      <input type="submit" name="update_status" value="Update" class="btn">
                  </form>

               </div>
         <?php 
            }
         } else {
            echo '<div class="no-requests">No laundry requests found.</div>';
         }
         ?>
      </h2>
   </div>
</section>

<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js" integrity="sha256-zSwVYXyqtWeUVNGHdZ40b0kTHc7sAp7ppwkWExMZpjM=" crossorigin="anonymous"></script>
<script src="../js/script.js"></script>
</body>
</html>