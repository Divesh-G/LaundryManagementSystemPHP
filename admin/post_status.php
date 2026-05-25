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

if (isset($_POST['send_status'])) {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        header('Location: dashboard.php?error=' . urlencode('Invalid request'));
        exit;
    }
    
    // Validate and sanitize inputs
    $order_id = filter_var($_POST['order_id'], FILTER_VALIDATE_INT);
    $status = trim($_POST['statusType']);
    $notes = trim($_POST['notes'] ?? '');
    
    // Validate status
    $valid_statuses = ['Order Received', 'In Progress', 'Ready for Pickup', 'Completed', 'Cancelled'];
    
    if ($order_id === false || $order_id <= 0) {
        header('Location: dashboard.php?error=' . urlencode('Invalid order ID'));
        exit;
    }
    
    if (!in_array($status, $valid_statuses)) {
        header('Location: dashboard.php?error=' . urlencode('Invalid status'));
        exit;
    }
    
    // Limit notes length
    if (strlen($notes) > 500) {
        $notes = substr($notes, 0, 500);
    }
    
    try {
        $stmt = $conn->prepare("UPDATE orders SET status = ?, admin_notes = ? WHERE id = ?");
        $stmt->execute([$status, $notes, $order_id]);
        
        if ($stmt->rowCount() > 0) {
            header('Location: dashboard.php?message=' . urlencode('Status updated successfully'));
        } else {
            header('Location: dashboard.php?error=' . urlencode('Order not found or no changes made'));
        }
    } catch (PDOException $e) {
        error_log('Database error: ' . $e->getMessage());
        header('Location: dashboard.php?error=' . urlencode('Failed to update status'));
    }
    
    exit;
} else {
    header('Location: dashboard.php');
    exit;
}
?>