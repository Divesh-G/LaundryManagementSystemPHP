<?php
session_start();
if (!isset($_SESSION["client_email"])) {
    header('Location: login.php');
    exit;
}

$emailFromDB = $_SESSION["client_email"] ?? '';

include 'includes/connect.php';

if (isset($_POST['send-pass'])) {
    $currentPW = $_POST['curr_pass'] ?? '';
    $newPW = $_POST['new_pass'] ?? '';
    $reNewPW = $_POST['re_new_pass'] ?? '';

    if (empty($currentPW) || empty($newPW) || empty($reNewPW)) {
        echo '<script>alert("All password fields are required.");location.href="password.php";</script>';
        exit();
    }

    if ($newPW !== $reNewPW) {
        echo '<script>alert("New passwords do not match. Please try again.");location.href="password.php";</script>';
        exit();
    }

    try {
        // Fetch the hashed password from the database
        $stmt = $conn->prepare("SELECT password FROM clients WHERE email = ?");
        $stmt->execute([$emailFromDB]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verify the current password against the stored hash
        if ($user && password_verify($currentPW, $user['password'] ?? '')) {
            // Hash the new password
            $new_hashed_password = password_hash($newPW, PASSWORD_DEFAULT);
            $update_stmt = $conn->prepare("UPDATE clients SET password = ? WHERE email = ?");
            $update_stmt->execute([$new_hashed_password, $emailFromDB]);
            echo '<script>alert("Password Updated Successfully. Please Login Again.");location.href="logout.php";</script>';
        } else {
            echo '<script>alert("Incorrect current password. Please try again.");location.href="password.php";</script>';
        }
    } catch (PDOException $e) {
        error_log('Database error: ' . $e->getMessage());
        echo '<script>alert("An error occurred. Please try again later.");location.href="password.php";</script>';
    }
} else {
    echo '<script>alert("Invalid request.");location.href="password.php";</script>';
}

exit;
?> 