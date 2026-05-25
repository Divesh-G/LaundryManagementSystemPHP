<?php
// Redirect to new admin login location
if (!headers_sent()) {
    header('Location: admin/index.php');
} else {
    echo '<script>window.location.href="admin/index.php";</script>';
}
exit;
?>