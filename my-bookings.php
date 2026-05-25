<?php
session_start();
if (!isset($_SESSION["client_email"])) {
    header("Location: login.php");
    exit();
}

include 'includes/connect.php';

$sessionEmail = $_SESSION["client_email"];

// Get client ID
$client_stmt = $conn->prepare("SELECT id, name FROM clients WHERE email = ?");
$client_stmt->execute([$sessionEmail]);
$client = $client_stmt->fetch(PDO::FETCH_ASSOC);

if (!$client) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Fetch client's bookings with service details
try {
    $bookings_stmt = $conn->prepare("
        SELECT o.*, s.name as service_name 
        FROM orders o 
        JOIN services s ON o.service_id = s.id 
        WHERE o.client_id = ? 
        ORDER BY o.created_at DESC
    ");
    $bookings_stmt->execute([$client['id']]);
    $bookings = $bookings_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Database error: ' . $e->getMessage());
    $bookings = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - Laundry Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="page-header">
   <h1>My Bookings</h1>
   <p>Track your laundry service history</p>
</div>

<section class="bookings-section">
    <div class="bookings-container">
        <?php if (count($bookings) > 0): ?>
            <div class="bookings-grid">
                <?php foreach ($bookings as $booking): ?>
                    <div class="booking-card">
                        <div class="booking-header">
                            <div class="booking-id">Order #<?php echo $booking['id']; ?></div>
                            <div class="booking-status status-<?php echo strtolower(str_replace(' ', '-', $booking['status'])); ?>">
                                <?php echo htmlspecialchars($booking['status']); ?>
                            </div>
                        </div>
                        
                        <div class="booking-details">
                            <div class="detail-item">
                                <i class="fas fa-cog"></i>
                                <span>Service: <?php echo htmlspecialchars($booking['service_name']); ?></span>
                            </div>
                            
                            <div class="detail-item">
                                <i class="fas fa-calendar"></i>
                                <span>Pickup: <?php echo date('M d, Y', strtotime($booking['pickup_date'])); ?></span>
                            </div>
                            
                            <?php if (!empty($booking['time_slot'])): ?>
                            <div class="detail-item">
                                <i class="fas fa-clock"></i>
                                <span>Time: <?php echo htmlspecialchars($booking['time_slot']); ?></span>
                            </div>
                            <?php endif; ?>
                            
                            <div class="detail-item">
                                <i class="fas fa-rupee-sign"></i>
                                <span>Amount: रु. <?php echo number_format($booking['total_amount'], 2); ?></span>
                            </div>
                            
                            <div class="detail-item">
                                <i class="fas fa-credit-card"></i>
                                <span>Payment: <?php echo htmlspecialchars($booking['payment_status']); ?></span>
                            </div>
                            
                            <div class="detail-item">
                                <i class="fas fa-calendar-plus"></i>
                                <span>Booked: <?php echo date('M d, Y', strtotime($booking['created_at'])); ?></span>
                            </div>
                        </div>
                        
                        <?php if (!empty($booking['description'])): ?>
                        <div class="booking-notes">
                            <strong>Special Instructions:</strong>
                            <p><?php echo htmlspecialchars($booking['description']); ?></p>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($booking['admin_notes'])): ?>
                        <div class="booking-notes admin-notes">
                            <strong>Admin Notes:</strong>
                            <p><?php echo htmlspecialchars($booking['admin_notes']); ?></p>
                        </div>
                        <?php endif; ?>
                        

                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-bookings">
                <div class="no-bookings-icon">
                    <i class="fas fa-calendar-times"></i>
                </div>
                <h3>No Bookings Yet</h3>
                <p>You haven't made any bookings yet. Start by booking your first laundry service!</p>
                <a href="book.php" class="btn-book-now">
                    <i class="fas fa-plus"></i> Book Now
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
.page-header {
   background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #667eea 100%);
   position: relative;
   color: white;
   text-align: center;
   padding: 4rem 2rem;
   overflow: hidden;
}

.page-header::before {
   content: '';
   position: absolute;
   top: 0;
   left: 0;
   right: 0;
   bottom: 0;
   background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="1" fill="%23ffffff" opacity="0.1"/><circle cx="80" cy="40" r="1" fill="%23ffffff" opacity="0.1"/><circle cx="40" cy="80" r="1" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>') repeat;
   opacity: 0.3;
}

.page-header h1 {
   font-size: 3.5rem;
   font-weight: 700;
   margin: 0;
   position: relative;
   z-index: 2;
   text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3);
}

.page-header p {
   font-size: 1.3rem;
   opacity: 0.95;
   margin: 0;
   position: relative;
   z-index: 2;
}

.bookings-section {
   padding: 4rem 2rem;
   background: #f8fafc;
   min-height: 80vh;
}

.bookings-container {
   max-width: 1200px;
   margin: 0 auto;
}

.bookings-grid {
   display: grid;
   grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
   gap: 2rem;
}

.booking-card {
   background: white;
   border-radius: 20px;
   box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
   overflow: hidden;
   transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
   border: 1px solid rgba(102, 126, 234, 0.1);
   position: relative;
}

.booking-card::before {
   content: '';
   position: absolute;
   top: 0;
   left: 0;
   right: 0;
   height: 4px;
   background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
}

.booking-card:hover {
   transform: translateY(-8px) scale(1.02);
   box-shadow: 0 25px 50px rgba(102, 126, 234, 0.2);
}

.booking-header {
   background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
   color: #333;
   padding: 2rem;
   display: flex;
   justify-content: space-between;
   align-items: center;
   border-bottom: 2px solid #f1f3f4;
}

.booking-id {
   font-size: 1.8rem;
   font-weight: 700;
   color: #2d3748;
   background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
   -webkit-background-clip: text;
   -webkit-text-fill-color: transparent;
   background-clip: text;
}

.booking-status {
   padding: 1rem 1.5rem;
   border-radius: 25px;
   font-size: 1.1rem;
   font-weight: 700;
   text-transform: uppercase;
   letter-spacing: 1px;
   box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
   border: 2px solid;
}

.status-order-received { 
   background: linear-gradient(135deg, #ffeaa7 0%, #fdcb6e 100%);
   color: #d63031;
   border-color: #fdcb6e;
}
.status-in-progress { 
   background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
   color: white;
   border-color: #0984e3;
}
.status-completed { 
   background: linear-gradient(135deg, #00b894 0%, #00a085 100%);
   color: white;
   border-color: #00a085;
}
.status-delivered { 
   background: linear-gradient(135deg, #55a3ff 0%, #003d82 100%);
   color: white;
   border-color: #003d82;
}

.booking-details {
   padding: 2.5rem;
   background: linear-gradient(135deg, #fafbfc 0%, #ffffff 100%);
}

.detail-item {
   display: flex;
   align-items: center;
   margin-bottom: 1.5rem;
   font-size: 1.3rem;
   padding: 1rem;
   background: white;
   border-radius: 12px;
   box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
   border-left: 4px solid #667eea;
   transition: all 0.3s ease;
}

.detail-item:hover {
   transform: translateX(5px);
   box-shadow: 0 4px 15px rgba(102, 126, 234, 0.1);
}

.detail-item i {
   width: 24px;
   font-size: 1.4rem;
   color: #667eea;
   margin-right: 1.5rem;
}

.detail-item span {
   font-weight: 500;
   color: #2d3748;
}

.booking-notes {
   padding: 1.5rem 2rem;
   background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
   margin: 0 2.5rem 1rem;
   border-radius: 15px;
   border: 1px solid rgba(102, 126, 234, 0.2);
}

.booking-notes.admin-notes {
   background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
   border: 1px solid rgba(255, 193, 7, 0.3);
}

.booking-notes strong {
   color: #2d3748;
   font-size: 1.2rem;
   display: block;
   margin-bottom: 0.5rem;
}

.booking-notes.admin-notes strong {
   color: #856404;
}

.booking-notes p {
   font-size: 1.1rem;
   color: #4a5568;
   line-height: 1.6;
   margin: 0;
}

.booking-notes.admin-notes p {
   color: #856404;
   font-weight: 500;
}



.no-bookings {
   text-align: center;
   padding: 4rem 2rem;
   background: white;
   border-radius: 15px;
   box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

.no-bookings-icon {
   font-size: 4rem;
   color: #667eea;
   margin-bottom: 2rem;
}

.no-bookings h3 {
   font-size: 2.5rem;
   color: #333;
   margin-bottom: 1rem;
   font-weight: 700;
}

.no-bookings p {
   font-size: 1.4rem;
   color: #666;
   margin-bottom: 2rem;
   line-height: 1.6;
}

.btn-book-now {
   background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
   color: white;
   padding: 1rem 2rem;
   border-radius: 8px;
   text-decoration: none;
   font-size: 1.1rem;
   font-weight: 600;
   transition: all 0.3s ease;
}

.btn-book-now:hover {
   transform: translateY(-2px);
   box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
}

@media (max-width: 768px) {
   .bookings-grid {
      grid-template-columns: 1fr;
   }
   
   .booking-header {
      flex-direction: column;
      gap: 1rem;
   }
}
</style>



<?php include 'includes/footer.php'; ?>

</body>
</html>