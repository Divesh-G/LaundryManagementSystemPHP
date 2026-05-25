<?php
include '../includes/connect.php';

// Hash the password
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Update the database
try {
    $update_stmt = $conn->prepare("UPDATE admins SET password = ? WHERE email = ?");
    $update_stmt->execute([$hashed_password, 'admin@example.com']);
    
    echo "Password updated successfully!<br>";
    echo "Email: admin@example.com<br>";
    echo "Password: admin123<br>";
    echo "Hashed: " . $hashed_password . "<br>";
    
} catch (PDOException $e) {
    echo "Error updating password: " . $e->getMessage();
}
?>