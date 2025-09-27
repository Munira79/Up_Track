<?php
session_start();
require 'db.php';


require 'src/PHPMailer.php';
require 'src/SMTP.php';
require 'src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $code = bin2hex(random_bytes(16));

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $message = "<div class='alert alert-warning'>Email already registered!</div>";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, verification_code) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $password, $code);

        if ($stmt->execute()) {
            $mail = new PHPMailer(true);
            try {
                // Server settings
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'zuarderm@gmail.com'; 
                $mail->Password = 'twsn jbqk edtc sbiw';   
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;

                // Recipients
                $mail->setFrom('your_email@gmail.com', 'UpTrack');
                $mail->addAddress($email, $name);

                // Content
                $mail->isHTML(true);
                $mail->Subject = 'Email Verification - UpTrack';
                $mail->Body    = "Hello $name,<br><br>Please click the link below to verify your email:<br><a href='http://localhost/UpTrack/verify_email.php?code=$code'>Verify Email</a>";

                $mail->send();
                $message = "<div class='alert alert-success'>Registration successful! Check your email to verify.</div>";
            } catch (Exception $e) {
                $message = "<div class='alert alert-danger'>Message could not be sent. Mailer Error: {$mail->ErrorInfo}</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Registration failed. Please try again.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - UpTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background-image: url('https://images.unsplash.com/photo-1516979187457-637abb4f9353?auto=format&fit=crop&w=1950&q=80');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            backdrop-filter: blur(2px);
        }

        .form-container {
            background-color: rgba(255, 255, 255, 0.95);
        }
    </style>
</head>
<body class="container p-5">
    <h2 class="mb-4 text-center">Register</h2>
    
    <!-- 🌓 Dark Mode Toggle -->
    <div class="text-center mb-3">
        <button onclick="toggleDark()" class="btn btn-dark">🌓 Toggle Dark Mode</button>
    </div>

    <!-- Alert message -->
    <?= $message ?>

    <!-- Register Form -->
    <form method="post" class="p-3 border rounded shadow form-container" style="max-width: 400px; margin: auto;">
        <input type="text" name="name" placeholder="Name" required class="form-control mb-2">
        <input type="email" name="email" placeholder="Email" required class="form-control mb-2">
        <input type="password" name="password" placeholder="Password" required class="form-control mb-2">
        <button type="submit" class="btn btn-primary w-100">Register</button>
    </form>

    <!-- 🌙 Dark Mode Script -->
    <script>
    function toggleDark() {
        document.body.classList.toggle("bg-dark");
        document.body.classList.toggle("text-light");
    }
    </script>
</body>
</html>
