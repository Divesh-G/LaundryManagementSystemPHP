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

try {
    include '../includes/connect.php';
} catch (Exception $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    header('Location: manage-users.php?error=' . urlencode('Database connection error'));
    exit;
}

// Check if the form was submitted with a client ID
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['client_id'])) {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        if (!headers_sent()) {
            header('Location: manage-users.php?error=' . urlencode('Invalid request'));
        } else {
            echo '<script>window.location.href="manage-users.php?error=' . urlencode('Invalid request') . '";</script>';
        }
        exit;
    }
    
    $client_id = filter_var($_POST['client_id'], FILTER_VALIDATE_INT);
    
    if ($client_id === false || $client_id <= 0) {
        header('Location: manage-users.php?error=' . urlencode('Invalid client ID'));
        exit;
    }
    
    try {
        // Check if client exists and has no active orders
        $check_stmt = $conn->prepare("SELECT COUNT(*) FROM orders WHERE client_id = ? AND status NOT IN ('Completed', 'Cancelled')");
        $check_stmt->execute([$client_id]);
        $active_orders = $check_stmt->fetchColumn();
        
        if ($active_orders > 0) {
            if (!headers_sent()) {
                header('Location: manage-users.php?error=' . urlencode('Cannot delete client with active orders'));
            } else {
                echo '<script>window.location.href="manage-users.php?error=' . urlencode('Cannot delete client with active orders') . '";</script>';
            }
            exit;
        }
        
        // Delete the client
        $stmt = $conn->prepare("DELETE FROM clients WHERE id = ?");
        $stmt->execute([$client_id]);
        
        if ($stmt->rowCount() > 0) {
            if (!headers_sent()) {
                header('Location: manage-users.php?message=' . urlencode('User deleted successfully'));
            } else {
                echo '<script>window.location.href="manage-users.php?message=' . urlencode('User deleted successfully') . '";</script>';
            }
        } else {
            if (!headers_sent()) {
                header('Location: manage-users.php?error=' . urlencode('User not found'));
            } else {
                echo '<script>window.location.href="manage-users.php?error=' . urlencode('User not found') . '";</script>';
            }
        }
    } catch (PDOException $e) {
        error_log('Database error: ' . $e->getMessage());
        header('Location: manage-users.php?error=' . urlencode('Database error occurred'));
    }
    
    exit;
}

// If accessed directly or without a client_id, just go back
header('Location: manage-users.php');
exit;