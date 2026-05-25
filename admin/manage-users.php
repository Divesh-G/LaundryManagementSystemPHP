<?php
session_start();

// Check authentication
if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

// Security headers
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('X-XSS-Protection: 1; mode=block');
}

include '../includes/connect.php';

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Fetch all clients
$clients_stmt = $conn->prepare("SELECT id, name, email, phone, address, created_at FROM clients ORDER BY created_at DESC");
$clients_stmt->execute();
$clients = $clients_stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Users</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous">
    <link rel="stylesheet" href="manage-users.css">
</head>
<body>

<section class="header">
   <a href="dashboard.php" class="logo">Admin Panel</a>
   <nav class="navbar">
      <a href="dashboard.php">Bookings</a>
      <a href="manage-users.php" class="active">Users</a>
      <a href="manage-services.php">Services</a>
      <a href="../logout.php">Log Out</a>
   </nav>
   <div id="menu-btn" class="fas fa-bars"></div>
</section>

<div class="heading" style="background:url(../images/managee.jpg) no-repeat">
   <h1>Manage Users</h1>
</div>

<section class="dashboard-container">
    <?php
    // Display messages
    if (isset($_GET['message'])) {
        echo '<div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center;">' . htmlspecialchars($_GET['message'], ENT_QUOTES, 'UTF-8') . '</div>';
    }
    if (isset($_GET['error'])) {
        echo '<div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center;">' . htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8') . '</div>';
    }
    ?>
    <table class="user-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Registered On</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clients as $client): ?>
            <tr>
                <td><?php echo htmlspecialchars($client['id']); ?></td>
                <td><?php echo htmlspecialchars($client['name']); ?></td>
                <td><?php echo htmlspecialchars($client['email']); ?></td>
                <td><?php echo htmlspecialchars($client['phone']); ?></td>
                <td><?php echo htmlspecialchars($client['address']); ?></td>
                <td><?php echo date('Y-m-d', strtotime($client['created_at'])); ?></td>
                <td>
                    <form action="delete-user.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.');">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="client_id" value="<?php echo htmlspecialchars($client['id'], ENT_QUOTES, 'UTF-8'); ?>">
                        <button type="submit" class="btn-delete">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<script src="../js/script.js"></script>
</body>
</html>