<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user name
$stmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$name = $user['name'] ?? 'User';

// Get current hour (24-hour format)
$hour = date('H');

if ($hour >= 5 && $hour < 12) {
    $greeting = "Good Morning";
} elseif ($hour >= 12 && $hour < 15) {
    $greeting = "Good Afternoon";
} elseif ($hour >= 15 && $hour < 21) {
    $greeting = "Good Evening";
} else {
    $greeting = "Good Night";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UpTrack - Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Animate.css CDN for animations -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        body {
            background: url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .dashboard-card {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
            max-width: 500px;
            width: 100%;
            text-align: center;
            animation: fadeInUp 1s ease-out;
        }

        .btn {
            margin: 10px 5px;
            width: 180px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }

        /* Custom fade-in-up animation (optional if not using animate.css) */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

    <div class="dashboard-card animate__animated animate__fadeInUp">
        <h2 class="mb-4">👋 <?= $greeting ?>, <?= htmlspecialchars($name) ?>! Welcome to your Dashboard</h2>

        <div class="d-flex flex-wrap justify-content-center">
            <a href="profile_view.php" class="btn btn-outline-primary">👤 Profile</a>
            <a href="add_skill.php" class="btn btn-outline-success">💡 Add Skill</a>
            <a href="add_exam.php" class="btn btn-outline-warning">📝 Add Exam</a>
            <a href="motivation.php" class="btn btn-outline-info">💬 Motivation</a>
            <a href="logout.php" class="btn btn-outline-danger">🚪 Logout</a>
        </div>
    </div>

</body>
</html>
