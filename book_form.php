<?php
session_start();
include 'includes/connect.php';

$message = '';
$messageClass = '';

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (isset($_POST['send'])) {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $message = 'Invalid request. Please try again.';
        $messageClass = 'error-msg';
        goto display_message;
    }

    // --- Login Check ---
    if (!isset($_SESSION['client_email'])) {
        $message = "You must be logged in to book.";
        $messageClass = "error-msg";
    } else {

        // --- Get Client ID ---
        $sessionEmail = $_SESSION['client_email'];
        $client_stmt = $conn->prepare("SELECT id FROM clients WHERE email = ?");
        $client_stmt->execute([$sessionEmail]);
        $result = $client_stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            $message = "Client not found. Please login again.";
            $messageClass = "error-msg";
        } else {

            $client_id      = $result['id'];
            $pickup_date    = filter_var($_POST['date'] ?? '', FILTER_SANITIZE_STRING);
            $service_id     = filter_var($_POST['servicetype'] ?? '', FILTER_VALIDATE_INT);
            $description    = trim($_POST['description'] ?? '');
            $phone          = filter_var($_POST['phone'] ?? '', FILTER_SANITIZE_STRING);
            $pickup_address = trim($_POST['pickup_address'] ?? '');
            $time_slot      = filter_var($_POST['time'] ?? '', FILTER_SANITIZE_STRING);
            
            // Validate required fields
            if (empty($pickup_date) || !$service_id || empty($phone) || empty($pickup_address)) {
                $message = "Please fill in all required fields.";
                $messageClass = "error-msg";
                goto display_message;
            }

            $items = [
                'Top Wear'    => (int)($_POST['topwear'] ?? 0),
                'Bottom Wear' => (int)($_POST['bottomwear'] ?? 0),
                'Woolen'      => (int)($_POST['woolen'] ?? 0),
                'Others'      => (int)($_POST['others'] ?? 0)
            ];

            try {
                // --- Start Transaction ---
                $conn->beginTransaction();

                // --- Create Order ---
                $order_stmt = $conn->prepare(
                    "INSERT INTO orders (client_id, service_id, pickup_date, description, phone, pickup_address, time_slot)
                     VALUES (?, ?, ?, ?, ?, ?, ?)"
                );
                $order_stmt->execute([$client_id, $service_id, $pickup_date, $description, $phone, $pickup_address, $time_slot]);

                $order_id = $conn->lastInsertId();

                // --- Fetch Prices ---
                $price_stmt = $conn->prepare(
                    "SELECT item_type, price FROM pricing WHERE service_id = ?"
                );
                $price_stmt->execute([$service_id]);
                $service_prices = $price_stmt->fetchAll(PDO::FETCH_KEY_PAIR);

                // --- Insert Order Items ---
                $item_stmt = $conn->prepare(
                    "INSERT INTO order_items (order_id, item_type, quantity, price_per_item)
                     VALUES (?, ?, ?, ?)"
                );

                $total_amount = 0;

                foreach ($items as $item_type => $quantity) {
                    if ($quantity > 0) {
                        $price = $service_prices[$item_type] ?? 0;
                        $item_stmt->execute([$order_id, $item_type, $quantity, $price]);
                        $total_amount += ($quantity * $price);
                    }
                }

                // --- Update Total ---
                $update_stmt = $conn->prepare(
                    "UPDATE orders SET total_amount = ? WHERE id = ?"
                );
                $update_stmt->execute([$total_amount, $order_id]);

                $conn->commit();

                // Get service name and client details for confirmation
                $service_stmt = $conn->prepare("SELECT name FROM services WHERE id = ?");
                $service_stmt->execute([$service_id]);
                $service_name = $service_stmt->fetchColumn();
                
                $client_stmt = $conn->prepare("SELECT name FROM clients WHERE id = ?");
                $client_stmt->execute([$client_id]);
                $client_name = $client_stmt->fetchColumn();

                $message = "success";
                $messageClass = "success-msg";

            } catch (Exception $e) {
                $conn->rollBack();
                error_log('Booking error: ' . $e->getMessage());
                $message = "Something went wrong. Please try again. Error: " . $e->getMessage();
                $messageClass = "error-msg";
            }
        }
    }
} else {
    $message = "Invalid request.";
    $messageClass = "error-msg";
}

display_message:
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Status - Laundry Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding-top: 40px;
        }
        
        .status-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            animation: slideUp 0.6s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .status-header {
            padding: 40px 30px 20px;
            text-align: center;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }
        
        .status-header.error {
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
        }
        
        .status-icon {
            font-size: 4rem;
            margin-bottom: 15px;
            animation: bounce 1s ease-in-out;
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }
        
        .status-title {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .status-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .booking-content {
            padding: 30px;
        }
        
        .booking-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .info-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            border-left: 4px solid #0078ff;
        }
        
        .info-label {
            font-size: 0.9rem;
            color: #6c757d;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 1.1rem;
            color: #333;
            font-weight: 600;
        }
        
        .items-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 12px;
            margin: 20px 0;
        }
        
        .items-title {
            font-size: 1.3rem;
            color: #333;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .items-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .item-card {
            background: white;
            padding: 15px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        
        .item-name {
            font-weight: 600;
            color: #333;
        }
        
        .item-details {
            text-align: right;
            color: #0078ff;
            font-weight: 600;
        }
        
        .total-section {
            background: linear-gradient(135deg, #0078ff 0%, #00d4ff 100%);
            color: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            margin: 20px 0;
        }
        
        .total-amount {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .total-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }
        
        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #0078ff 0%, #00d4ff 100%);
            color: white;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        
        .error-content {
            padding: 40px;
            text-align: center;
        }
        
        .error-message {
            font-size: 1.2rem;
            color: #333;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .status-header {
                padding: 30px 20px 15px;
            }
            
            .status-title {
                font-size: 1.8rem;
            }
            
            .booking-content {
                padding: 20px;
            }
            
            .booking-grid {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <?php if (!empty($message)) : ?>
            <?php if ($message === "success"): ?>
                <div class="status-card">
                    <div class="status-header">
                        <div class="status-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h1 class="status-title">Booking Confirmed!</h1>
                        <p class="status-subtitle">Your laundry service has been successfully booked</p>
                    </div>
                    
                    <div class="booking-content">
                        <div class="booking-grid">
                            <div class="info-card">
                                <div class="info-label">Order ID</div>
                                <div class="info-value">#<?php echo $order_id; ?></div>
                            </div>
                            <div class="info-card">
                                <div class="info-label">Customer</div>
                                <div class="info-value"><?php echo htmlspecialchars($client_name); ?></div>
                            </div>
                            <div class="info-card">
                                <div class="info-label">Service Type</div>
                                <div class="info-value"><?php echo htmlspecialchars($service_name); ?></div>
                            </div>
                            <div class="info-card">
                                <div class="info-label">Pickup Date</div>
                                <div class="info-value"><?php echo htmlspecialchars($pickup_date); ?></div>
                            </div>
                            <div class="info-card">
                                <div class="info-label">Time Slot</div>
                                <div class="info-value"><?php echo htmlspecialchars($time_slot); ?></div>
                            </div>
                            <div class="info-card">
                                <div class="info-label">Phone</div>
                                <div class="info-value"><?php echo htmlspecialchars($phone); ?></div>
                            </div>
                        </div>
                        
                        <div class="info-card" style="grid-column: 1 / -1;">
                            <div class="info-label">Pickup Address</div>
                            <div class="info-value"><?php echo htmlspecialchars($pickup_address); ?></div>
                        </div>
                        
                        <div class="items-section">
                            <h3 class="items-title">
                                <i class="fas fa-tshirt"></i>
                                Items & Pricing
                            </h3>
                            <div class="items-list">
                                <?php foreach ($items as $item_type => $quantity): ?>
                                    <?php if ($quantity > 0): ?>
                                        <div class="item-card">
                                            <div class="item-name"><?php echo $item_type; ?></div>
                                            <div class="item-details">
                                                <?php echo $quantity; ?> pcs<br>
                                                <small>रु. <?php echo ($service_prices[$item_type] ?? 0) * $quantity; ?></small>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <div class="total-section">
                            <div class="total-amount">रु. <?php echo $total_amount; ?></div>
                            <div class="total-label">Total Amount</div>
                        </div>
                        
                        <?php if (!empty($description)): ?>
                            <div class="info-card">
                                <div class="info-label">Special Instructions</div>
                                <div class="info-value"><?php echo htmlspecialchars($description); ?></div>
                            </div>
                        <?php endif; ?>
                        
                        <div class="action-buttons">
                            <a href="book.php" class="btn btn-primary">
                                <i class="fas fa-plus"></i>
                                Book Another Service
                            </a>
                            <a href="home.php" class="btn btn-secondary">
                                <i class="fas fa-home"></i>
                                Return to Home
                            </a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="status-card">
                    <div class="status-header error">
                        <div class="status-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <h1 class="status-title">Booking Failed</h1>
                        <p class="status-subtitle">There was an issue with your booking</p>
                    </div>
                    
                    <div class="error-content">
                        <div class="error-message">
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                        
                        <div class="action-buttons">
                            <a href="book.php" class="btn btn-primary">
                                <i class="fas fa-redo"></i>
                                Try Again
                            </a>
                            <a href="home.php" class="btn btn-secondary">
                                <i class="fas fa-home"></i>
                                Return to Home
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>
