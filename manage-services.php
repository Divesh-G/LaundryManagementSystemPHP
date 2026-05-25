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

include '../includes/connect.php';

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle Add/Update/Delete Service
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        header('Location: manage-services.php?error=' . urlencode('Invalid request'));
        exit;
    }
    
    // Add new service
    if (isset($_POST['add_service'])) {
        $service_name = isset($_POST['service_name']) ? trim($_POST['service_name']) : '';
        if (!empty($service_name)) {
            try {
                $stmt = $conn->prepare("INSERT INTO services (name) VALUES (?)");
                $stmt->execute([$service_name]);
                header('Location: manage-services.php?message=' . urlencode('Service added successfully'));
            } catch (PDOException $e) {
                error_log('Database error: ' . $e->getMessage());
                header('Location: manage-services.php?error=' . urlencode('Failed to add service'));
            }
        } else {
            header('Location: manage-services.php?error=' . urlencode('Service name is required'));
        }
    }
    // Update pricing
    elseif (isset($_POST['update_pricing'])) {
        $service_id = filter_var($_POST['service_id'] ?? 0, FILTER_VALIDATE_INT);
        $prices = $_POST['prices'] ?? [];
        
        if ($service_id === false || $service_id <= 0) {
            header('Location: manage-services.php?error=' . urlencode('Invalid service ID'));
            exit;
        }

        try {
            foreach ($prices as $item_type => $price) {
                $price = (float)($price ?? 0);
                $item_type = trim($item_type);
                
                if (empty($item_type)) continue;
                
                // Check if price exists
                $check_stmt = $conn->prepare("SELECT id FROM pricing WHERE service_id = ? AND item_type = ?");
                $check_stmt->execute([$service_id, $item_type]);
                if ($check_stmt->fetch()) {
                    // Update existing price
                    $update_stmt = $conn->prepare("UPDATE pricing SET price = ? WHERE service_id = ? AND item_type = ?");
                    $update_stmt->execute([$price, $service_id, $item_type]);
                } else {
                    // Insert new price
                    $insert_stmt = $conn->prepare("INSERT INTO pricing (service_id, item_type, price) VALUES (?, ?, ?)");
                    $insert_stmt->execute([$service_id, $item_type, $price]);
                }
            }
            header('Location: manage-services.php?message=' . urlencode('Prices updated successfully'));
        } catch (PDOException $e) {
            error_log('Database error: ' . $e->getMessage());
            header('Location: manage-services.php?error=' . urlencode('Failed to update prices'));
        }
    }
    exit;
}

// Fetch services with error handling
try {
    $services = $conn->query("SELECT * FROM services ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Database error: ' . $e->getMessage());
    $services = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Services & Pricing</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .management-container { padding: 2rem; max-width: 1200px; margin: auto; }
        .service-card { background: #fff; padding: 2rem; border-radius: 8px; box-shadow: var(--box-shadow); margin-bottom: 2rem; }
        .service-card h3 { font-size: 2.2rem; color: var(--black); border-bottom: 1px solid #eee; padding-bottom: 1rem; margin-bottom: 1rem; }
        .price-inputs { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1.5rem; }
        .inputBox label { font-size: 1.4rem; color: var(--light-black); display: block; margin-bottom: .5rem; }
        .inputBox input { width: 100%; padding: 1rem; border: var(--border); font-size: 1.6rem; }
        .btn-small { font-size: 1.5rem; padding: 0.8rem 2rem; margin-top: 1rem; }
    </style>
</head>
<body>

<section class="header">
   <a href="dashboard.php" class="logo">Admin Panel</a>
   <nav class="navbar">
      <a href="dashboard.php">Requests</a>
      <a href="manage-services.php">Services</a>
      <a href="../logout.php">Log Out</a>
   </nav>
   <div id="menu-btn" class="fas fa-bars"></div>
</section>

<div class="heading" style="background:url(../images/header-bg-2.png) no-repeat">
   <h1>Services & Pricing</h1>
</div>

<section class="management-container">
    <?php
    // Display messages
    if (isset($_GET['message'])) {
        echo '<div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center;">' . htmlspecialchars($_GET['message'], ENT_QUOTES, 'UTF-8') . '</div>';
    }
    if (isset($_GET['error'])) {
        echo '<div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center;">' . htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8') . '</div>';
    }
    ?>

    <!-- Add New Service -->
    <div class="service-card">
        <h3>Add a New Service</h3>
        <form method="POST" action="manage-services.php">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
            <div class="inputBox">
                <label for="service_name">Service Name</label>
                <input type="text" name="service_name" placeholder="e.g., Shoe Cleaning" required>
            </div>
            <input type="submit" name="add_service" value="Add Service" class="btn btn-small">
        </form>
    </div>

    <!-- Manage Existing Services -->
    <?php foreach ($services as $service): ?>
    <div class="service-card">
        <h3><?php echo htmlspecialchars($service['name']); ?></h3>
        <form method="POST" action="manage-services.php">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="service_id" value="<?php echo htmlspecialchars($service['id'], ENT_QUOTES, 'UTF-8'); ?>">
            <div class="price-inputs">
                <?php
                // Define standard item types
                $item_types = ['Top Wear', 'Bottom Wear', 'Woolen', 'Others'];
                
                // Fetch existing prices for this service
                $pricing_stmt = $conn->prepare("SELECT item_type, price FROM pricing WHERE service_id = ?");
                $pricing_stmt->execute([$service['id']]);
                $prices = $pricing_stmt->fetchAll(PDO::FETCH_KEY_PAIR);
                
                foreach ($item_types as $item_type):
                    $current_price = $prices[$item_type] ?? '0.00';
                ?>
                <div class="inputBox">
                    <label for="prices[<?php echo $item_type; ?>]"><?php echo htmlspecialchars($item_type); ?></label>
                    <input type="number" step="0.01" name="prices[<?php echo htmlspecialchars($item_type); ?>]" value="<?php echo htmlspecialchars($current_price); ?>">
                </div>
                <?php endforeach; ?>
            </div>
            <input type="submit" name="update_pricing" value="Update Prices" class="btn btn-small">
        </form>
    </div>
    <?php endforeach; ?>

</section>

<script src="../js/script.js"></script>
</body>
</html>