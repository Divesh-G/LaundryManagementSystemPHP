<?php
include 'includes/connect.php';

if (isset($_POST['send'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $securityquestion = trim($_POST['securityquestion'] ?? '');
    $securityanswer = trim($_POST['securityanswer'] ?? '');

    // ✅ Empty field check
    if (empty($name) || empty($email) || empty($password) || empty($phone) || empty($address) || empty($securityquestion) || empty($securityanswer)) {
        echo '<script>alert("Fields cannot be empty"); location.href="signup.php";</script>';
        exit();
    }

    // ✅ Validate name is not just numbers
    if (is_numeric($name)) {
        echo '<script>alert("Name cannot be only numbers. Please enter a valid name."); location.href="signup.php";</script>';
        exit();
    }

    // ✅ Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo '<script>alert("Invalid email format."); location.href="signup.php";</script>';
        exit();
    }

    // ✅ Validate password length
    if (strlen($password) < 8) {
        echo '<script>alert("Password must be at least 8 characters long."); location.href="signup.php";</script>';
        exit();
    }

    // ✅ Check if passwords match
    if ($password !== $confirm_password) {
        echo '<script>alert("Passwords do not match. Please try again."); location.href="signup.php";</script>';
        exit();
    }

    // ✅ Check if email already exists
    $check = $conn->prepare("SELECT email FROM clients WHERE email = ?");
    $check->execute([$email]);

    if ($check->rowCount() > 0) {
        echo '<script>alert("User with the same email already exists. Please use a different email or log in."); location.href="signup.php";</script>';
        exit();
    }

    // ✅ Secure password hashing
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // ✅ Insert user with prepared statement
    $stmt = $conn->prepare("INSERT INTO clients (name, email, password, phone, address, security_question, security_answer) VALUES (?, ?, ?, ?, ?, ?, ?)");

    if ($stmt->execute([$name, $email, $hashed_password, $phone, $address, $securityquestion, $securityanswer])) {
        echo '<script>alert("Account Created Successfully. Please Login."); location.href="login.php";</script>';
    } else {
        // For debugging, you can log the error. Don't show it to the user.
        // error_log("Signup failed: " . implode(" - ", $stmt->errorInfo()));
        echo '<script>alert("An error occurred. Please try again later."); location.href="signup.php";</script>';
    }

}
?>
