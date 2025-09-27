<?php
require 'db.php';
if (isset($_GET['code'])) {
    $code = $_GET['code'];
    $stmt = $conn->prepare("UPDATE users SET verified = 1 WHERE verification_code = ?");
    $stmt->bind_param("s", $code);
    $stmt->execute();
    echo "Email verified. <a href='login.php'>Login Now</a>";
}
?>
