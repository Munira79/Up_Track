<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$id = $_SESSION['user_id'];

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $stmt = $conn->prepare("UPDATE users SET name=? WHERE id=?");
    $stmt->bind_param("si", $name, $id);
    if ($stmt->execute()) {
        $message = "Profile updated successfully!";
    } else {
        $message = "Update failed. Please try again.";
    }
}

$stmt = $conn->prepare("SELECT name, email FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Update Profile | UpTrack</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    
    <style>
        body {
            /* Dynamic background image */
            background: url('https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1470&q=80') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Overlay container for form */
        .profile-container {
            background: rgba(255, 255, 255, 0.9);
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.25);
            max-width: 400px;
            width: 100%;
            text-align: center;
        }
        
        h2 {
            margin-bottom: 25px;
            font-weight: 700;
            color: #333;
        }
        
        .form-control {
            border-radius: 10px;
        }
        
        .btn-info {
            width: 100%;
            border-radius: 10px;
            font-weight: 600;
        }
        
        /* Success and error messages */
        .message {
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        /* Responsive adjustments */
        @media (max-width: 480px) {
            .profile-container {
                padding: 25px 20px;
            }
        }
    </style>
</head>
<body>

<div class="profile-container">
    <h2>Update Profile</h2>
    
    <?php if ($message): ?>
        <div class="alert alert-info message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post" novalidate>
        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" placeholder="Your Name" class="form-control mb-3" required>
        <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled class="form-control mb-3" aria-label="Email (cannot be changed)">
        <button type="submit" class="btn btn-info">Update</button>
    </form>
</div>

</body>
</html>
