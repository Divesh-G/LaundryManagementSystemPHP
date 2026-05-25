<?php
if (session_status() === PHP_SESSION_NONE) {
    if (!session_start()) {
        error_log('Failed to start session');
        die('Session initialization failed');
    }
}

try {
    include '../includes/connect.php';
} catch (Exception $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    die('Database connection error');
}

if(!isset($_SESSION['admin_id'])){
   if (!headers_sent()) {
       header('location:index.php');
   } else {
       echo '<script>window.location.href="index.php";</script>';
   }
   exit;
}

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    try {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    } catch (Exception $e) {
        error_log('Failed to generate CSRF token: ' . $e->getMessage());
        $_SESSION['csrf_token'] = hash('sha256', uniqid(mt_rand(), true) . microtime());
    }
}

$message = '';

// Add new service with pricing
if(isset($_POST['add_service'])){
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $message = 'Invalid request. Please try again.';
    } else {
    $service_name = filter_var(trim($_POST['service_name']), FILTER_SANITIZE_STRING);
    $description = filter_var(trim($_POST['description']), FILTER_SANITIZE_STRING);
    $topwear = filter_var($_POST['topwear_price'], FILTER_VALIDATE_INT);
    $bottomwear = filter_var($_POST['bottomwear_price'], FILTER_VALIDATE_INT);
    $woolen = filter_var($_POST['woolen_price'], FILTER_VALIDATE_INT);
    $others = filter_var($_POST['others_price'], FILTER_VALIDATE_INT);
    
    // Handle image upload
    $image_name = 'default.jpg';
    if(isset($_FILES['service_image']) && $_FILES['service_image']['error'] == 0){
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['service_image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if(in_array($ext, $allowed)){
            $image_name = uniqid() . '.' . $ext;
            $upload_path = '../uploads/services/' . $image_name;
            
            if(!is_dir('../uploads/services/')){
                mkdir('../uploads/services/', 0755, true);
            }
            
            if(!move_uploaded_file($_FILES['service_image']['tmp_name'], $upload_path)){
                $image_name = 'default.jpg';
            }
        }
    }
    
    if(!empty($service_name)){
        try {
            $conn->beginTransaction();
            
            // Insert service
            $stmt = $conn->prepare("INSERT INTO services (name, description, image) VALUES (?, ?, ?)");
            $stmt->execute([$service_name, $description, $image_name]);
            $service_id = $conn->lastInsertId();
            
            // Insert pricing
            $pricing_stmt = $conn->prepare("INSERT INTO pricing (service_id, item_type, price) VALUES (?, ?, ?)");
            $pricing_stmt->execute([$service_id, 'Top Wear', $topwear]);
            $pricing_stmt->execute([$service_id, 'Bottom Wear', $bottomwear]);
            $pricing_stmt->execute([$service_id, 'Woolen', $woolen]);
            $pricing_stmt->execute([$service_id, 'Others', $others]);
            
            $conn->commit();
            $message = 'Service and pricing added successfully!';
        } catch (PDOException $e) {
            $conn->rollBack();
            error_log('Database error: ' . $e->getMessage());
            $message = 'Error adding service.';
        }
    }
    }
}

// Update pricing
if(isset($_POST['update_pricing'])){
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $message = 'Invalid request. Please try again.';
    } else {
    $service_id = filter_var($_POST['service_id'], FILTER_VALIDATE_INT);
    $topwear = $_POST['topwear_price'];
    $bottomwear = $_POST['bottomwear_price'];
    $woolen = $_POST['woolen_price'];
    $others = $_POST['others_price'];
    
    try {
        $conn->beginTransaction();
        
        // Delete existing pricing
        $delete_stmt = $conn->prepare("DELETE FROM pricing WHERE service_id = ?");
        $delete_stmt->execute([$service_id]);
        
        // Insert new pricing
        $insert_stmt = $conn->prepare("INSERT INTO pricing (service_id, item_type, price) VALUES (?, ?, ?)");
        $insert_stmt->execute([$service_id, 'Top Wear', $topwear]);
        $insert_stmt->execute([$service_id, 'Bottom Wear', $bottomwear]);
        $insert_stmt->execute([$service_id, 'Woolen', $woolen]);
        $insert_stmt->execute([$service_id, 'Others', $others]);
        
        $conn->commit();
        $message = 'Pricing updated successfully!';
    } catch (PDOException $e) {
        $conn->rollBack();
        error_log('Database error: ' . $e->getMessage());
        $message = 'Error updating pricing.';
    }
    }
}

// Update service image
if(isset($_POST['update_image'])){
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $message = 'Invalid request. Please try again.';
    } else {
        $service_id = filter_var($_POST['service_id'], FILTER_VALIDATE_INT);
        
        if(isset($_FILES['service_image']) && $_FILES['service_image']['error'] == 0){
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['service_image']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if(in_array($ext, $allowed)){
                $image_name = uniqid() . '.' . $ext;
                $upload_path = '../uploads/services/' . $image_name;
                
                if(!is_dir('../uploads/services/')){
                    mkdir('../uploads/services/', 0755, true);
                }
                
                if(move_uploaded_file($_FILES['service_image']['tmp_name'], $upload_path)){
                    try {
                        $stmt = $conn->prepare("UPDATE services SET image = ? WHERE id = ?");
                        $stmt->execute([$image_name, $service_id]);
                        $message = 'Image updated successfully!';
                    } catch (PDOException $e) {
                        error_log('Database error: ' . $e->getMessage());
                        $message = 'Error updating image.';
                    }
                } else {
                    $message = 'Failed to upload image.';
                }
            } else {
                $message = 'Invalid image format. Use JPG, PNG, or GIF.';
            }
        } else {
            $message = 'Please select an image file.';
        }
    }
}

// Delete service image
if(isset($_POST['delete_image'])){
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $message = 'Invalid request. Please try again.';
    } else {
        $service_id = filter_var($_POST['service_id'], FILTER_VALIDATE_INT);
        
        try {
            $stmt = $conn->prepare("UPDATE services SET image = 'default.jpg' WHERE id = ?");
            $stmt->execute([$service_id]);
            $message = 'Image deleted successfully!';
        } catch (PDOException $e) {
            error_log('Database error: ' . $e->getMessage());
            $message = 'Error deleting image.';
        }
    }
}

// Update service details
if(isset($_POST['update_service'])){
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $message = 'Invalid request. Please try again.';
    } else {
        $service_id = filter_var($_POST['service_id'], FILTER_VALIDATE_INT);
        $service_name = filter_var(trim($_POST['service_name']), FILTER_SANITIZE_STRING);
        $description = filter_var(trim($_POST['description']), FILTER_SANITIZE_STRING);
        
        if(!empty($service_name)){
            try {
                $stmt = $conn->prepare("UPDATE services SET name = ?, description = ? WHERE id = ?");
                $stmt->execute([$service_name, $description, $service_id]);
                $message = 'Service updated successfully!';
            } catch (PDOException $e) {
                error_log('Database error: ' . $e->getMessage());
                $message = 'Error updating service.';
            }
        } else {
            $message = 'Service name cannot be empty.';
        }
    }
}

// Delete service
if(isset($_POST['delete_service'])){
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $message = 'Invalid request. Please try again.';
    } else {
    $service_id = filter_var($_POST['service_id'], FILTER_VALIDATE_INT);
    
    try {
        $conn->beginTransaction();
        
        // Delete pricing first
        $delete_pricing = $conn->prepare("DELETE FROM pricing WHERE service_id = ?");
        $delete_pricing->execute([$service_id]);
        
        // Delete service
        $delete_service = $conn->prepare("DELETE FROM services WHERE id = ?");
        $delete_service->execute([$service_id]);
        
        $conn->commit();
        $message = 'Service deleted successfully!';
    } catch (PDOException $e) {
        $conn->rollBack();
        error_log('Database error: ' . $e->getMessage());
        $message = 'Error deleting service.';
    }
    }
}

// Get all services
$services_stmt = $conn->prepare("SELECT * FROM services ORDER BY id");
$services_stmt->execute();
$services = $services_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin - Manage Services</title>
   <link rel="stylesheet" href="../css/style.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous">
   <link rel="stylesheet" href="manage-services.css">
</head>
<body>

<section class="header">
   <a href="dashboard.php" class="logo">Admin Panel</a>
   <nav class="navbar">
      <a href="dashboard.php">Bookings</a>
      <a href="manage-users.php">Users</a>
      <a href="manage-services.php" class="active">Services</a>
      <a href="../logout.php">Log Out</a>
   </nav>
   <div id="menu-btn" class="fas fa-bars"></div>
</section>

<section class="dashboard-container">
   <?php if($message): ?>
      <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center;">
         <?php echo htmlspecialchars($message); ?>
      </div>
   <?php endif; ?>

   <!-- Add New Service Form -->
   <div class="add-service-form">
      <h2><i class="fas fa-plus"></i> Add New Service</h2>
      <form method="post" class="service-form" enctype="multipart/form-data">
         <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
         <div class="form-row">
            <input type="text" name="service_name" placeholder="Service Name" required>
            <textarea name="description" placeholder="Description" rows="2" required></textarea>
            <input type="file" name="service_image" accept="image/*">
         </div>
         <div class="pricing-row">
            <input type="number" name="topwear_price" placeholder="Top Wear Price (रु.)" min="0" required>
            <input type="number" name="bottomwear_price" placeholder="Bottom Wear Price (रु.)" min="0" required>
            <input type="number" name="woolen_price" placeholder="Woolen Price (रु.)" min="0" required>
            <input type="number" name="others_price" placeholder="Others Price (रु.)" min="0" required>
            <button type="submit" name="add_service" class="btn-add">Add Service</button>
         </div>
      </form>
   </div>

   <!-- Services Table -->
   <table class="service-table">
      <thead>
         <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Service Name</th>
            <th>Description</th>
            <th>Top Wear (रु.)</th>
            <th>Bottom Wear (रु.)</th>
            <th>Woolen (रु.)</th>
            <th>Others (रु.)</th>
            <th>Actions</th>
         </tr>
      </thead>
      <tbody>
         <?php foreach($services as $service): ?>
            <?php
            $pricing_stmt = $conn->prepare("SELECT item_type, price FROM pricing WHERE service_id = ?");
            $pricing_stmt->execute([$service['id']]);
            $pricing = $pricing_stmt->fetchAll(PDO::FETCH_KEY_PAIR);
            ?>
            <tr>
               <td><?php echo htmlspecialchars($service['id']); ?></td>
               <td><img src="../uploads/services/<?php echo htmlspecialchars($service['image']); ?>" alt="Service"></td>
               <td><?php echo htmlspecialchars($service['name']); ?></td>
               <td><?php echo htmlspecialchars($service['description']); ?></td>
               <td><?php echo $pricing['Top Wear'] ?? 0; ?></td>
               <td><?php echo $pricing['Bottom Wear'] ?? 0; ?></td>
               <td><?php echo $pricing['Woolen'] ?? 0; ?></td>
               <td><?php echo $pricing['Others'] ?? 0; ?></td>
               <td>
                  <button class="btn-edit" onclick="editServiceDetails(<?php echo $service['id']; ?>)">Edit Service</button>
                  <button class="btn-edit" onclick="editService(<?php echo $service['id']; ?>)">Edit Pricing</button>
                  <button class="btn-edit" onclick="editImage(<?php echo $service['id']; ?>)">Change Image</button>
                  <form method="post" style="display: inline; margin-left: 10px;" onsubmit="return confirm('Are you sure you want to delete this service? This will also delete all pricing data.')">
                     <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                     <input type="hidden" name="service_id" value="<?php echo htmlspecialchars($service['id']); ?>">
                     <button type="submit" name="delete_service" class="btn-delete">Delete</button>
                  </form>
               </td>
            </tr>
            <tr class="pricing-row" id="pricing-<?php echo $service['id']; ?>" style="display: none;">
               <td colspan="9">
                  <form method="post" class="pricing-form">
                     <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                     <input type="hidden" name="service_id" value="<?php echo htmlspecialchars($service['id']); ?>">
                     <div class="pricing-inputs">
                        <input type="number" name="topwear_price" value="<?php echo $pricing['Top Wear'] ?? 0; ?>" placeholder="Top Wear" min="0">
                        <input type="number" name="bottomwear_price" value="<?php echo $pricing['Bottom Wear'] ?? 0; ?>" placeholder="Bottom Wear" min="0">
                        <input type="number" name="woolen_price" value="<?php echo $pricing['Woolen'] ?? 0; ?>" placeholder="Woolen" min="0">
                        <input type="number" name="others_price" value="<?php echo $pricing['Others'] ?? 0; ?>" placeholder="Others" min="0">
                        <button type="submit" name="update_pricing" class="btn-save">Save</button>
                        <button type="button" class="btn-cancel" onclick="editService(<?php echo $service['id']; ?>)">Cancel</button>
                     </div>
                  </form>
               </td>
            </tr>
            <tr class="service-row" id="service-<?php echo $service['id']; ?>" style="display: none;">
               <td colspan="9">
                  <form method="post" class="service-form">
                     <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                     <input type="hidden" name="service_id" value="<?php echo htmlspecialchars($service['id']); ?>">
                     <div class="service-inputs">
                        <input type="text" name="service_name" value="<?php echo htmlspecialchars($service['name']); ?>" placeholder="Service Name" required>
                        <textarea name="description" placeholder="Description" rows="2"><?php echo htmlspecialchars($service['description']); ?></textarea>
                        <button type="submit" name="update_service" class="btn-save">Update Service</button>
                        <button type="button" class="btn-cancel" onclick="editServiceDetails(<?php echo $service['id']; ?>)">Cancel</button>
                     </div>
                  </form>
               </td>
            </tr>
            <tr class="image-row" id="image-<?php echo $service['id']; ?>" style="display: none;">
               <td colspan="9">
                  <form method="post" class="image-form" enctype="multipart/form-data">
                     <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                     <input type="hidden" name="service_id" value="<?php echo htmlspecialchars($service['id']); ?>">
                     <div class="image-inputs">
                        <input type="file" name="service_image" accept="image/*" required>
                        <button type="submit" name="update_image" class="btn-save">Upload Image</button>
                        <button type="button" class="btn-cancel" onclick="editImage(<?php echo $service['id']; ?>)">Cancel</button>
                     </div>
                  </form>
               </td>
            </tr>

         <?php endforeach; ?>
      </tbody>
   </table>
</section>



<script>
function editService(serviceId) {
   const pricingRow = document.getElementById('pricing-' + serviceId);
   if (pricingRow.style.display === 'none') {
      pricingRow.style.display = 'table-row';
   } else {
      pricingRow.style.display = 'none';
   }
}

function editServiceDetails(serviceId) {
   const serviceRow = document.getElementById('service-' + serviceId);
   if (serviceRow.style.display === 'none') {
      serviceRow.style.display = 'table-row';
   } else {
      serviceRow.style.display = 'none';
   }
}

function editImage(serviceId) {
   const imageRow = document.getElementById('image-' + serviceId);
   if (imageRow.style.display === 'none') {
      imageRow.style.display = 'table-row';
   } else {
      imageRow.style.display = 'none';
   }
}


</script>
<script src="../js/script.js"></script>

</body>
</html>