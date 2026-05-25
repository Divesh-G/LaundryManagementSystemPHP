<?php
session_start();
include 'includes/connect.php';

if (!isset($_SESSION['client_email'])) {
    header('Location: login.php');
    exit;
}

// CSRF protection
if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    header('Location: profile.php?error=Invalid request');
    exit;
}

$email = $_SESSION['client_email'];
$name = trim($_POST['name'] ?? '');
$username = trim($_POST['username'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');

// Validate inputs
if (empty($name) || empty($username) || empty($phone) || empty($address)) {
    header('Location: profile.php?error=All fields are required');
    exit;
}

try {
    $conn->beginTransaction();
    
    // Handle profile picture upload
    $profilePicture = null;
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/profiles/';
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $maxSize = 5 * 1024 * 1024; // 5MB
        
        $fileType = $_FILES['profile_picture']['type'];
        $fileSize = $_FILES['profile_picture']['size'];
        
        if (!in_array($fileType, $allowedTypes)) {
            throw new Exception('Invalid file type. Only JPG, PNG, and GIF are allowed.');
        }
        
        if ($fileSize > $maxSize) {
            throw new Exception('File size too large. Maximum 5MB allowed.');
        }
        
        $fileExtension = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
        $fileName = uniqid() . '.' . $fileExtension;
        $uploadPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $uploadPath)) {
            $profilePicture = $fileName;
        }
    }
    
    // Update profile
    if ($profilePicture) {
        $stmt = $conn->prepare("UPDATE clients SET name = ?, username = ?, phone = ?, address = ?, profile_picture = ? WHERE email = ?");
        $stmt->execute([$name, $username, $phone, $address, $profilePicture, $email]);
    } else {
        $stmt = $conn->prepare("UPDATE clients SET name = ?, username = ?, phone = ?, address = ? WHERE email = ?");
        $stmt->execute([$name, $username, $phone, $address, $email]);
    }
    
    $conn->commit();
    header('Location: profile.php?success=Profile updated successfully');
    
} catch (Exception $e) {
    $conn->rollBack();
    error_log('Profile update error: ' . $e->getMessage());
    header('Location: profile.php?error=' . urlencode($e->getMessage()));
}
?>