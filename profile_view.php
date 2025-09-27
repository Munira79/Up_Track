<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT name, email FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    echo "User not found.";
    exit;
}

// Fetch user skills
$stmt2 = $conn->prepare("SELECT skill_name, status FROM skills WHERE user_id=?");
$stmt2->bind_param("i", $id);
$stmt2->execute();
$skills_result = $stmt2->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile - UpTrack</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: url('https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1470&q=80') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .profile-card {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
            max-width: 500px;
            width: 100%;
            text-align: center;
        }
        h2 {
            margin-bottom: 30px;
        }
        .info {
            font-size: 1.2rem;
            margin-bottom: 20px;
            text-align: left;
        }
        .skills-list {
            text-align: left;
            margin-top: 20px;
        }
        .skills-list ul {
            list-style-type: none;
            padding-left: 0;
        }
        .skills-list li {
            padding: 6px 10px;
            background: #e9ecef;
            margin-bottom: 6px;
            border-radius: 6px;
        }
        .btn-group {
            margin-top: 20px;
        }
        .btn-group a {
            margin: 0 10px;
            min-width: 130px;
        }
    </style>
</head>
<body>

<div class="profile-card">
    <h2>Your Profile</h2>
    <div class="info"><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></div>
    <div class="info"><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></div>

    <div class="skills-list">
        <h4>🛠️ Your Skills</h4>
        <?php if ($skills_result->num_rows > 0): ?>
            <ul>
                <?php while ($skill = $skills_result->fetch_assoc()): ?>
                    <li><?= htmlspecialchars($skill['skill_name']) ?> — <em><?= htmlspecialchars($skill['status']) ?></em></li>
                <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <p>No skills added yet.</p>
        <?php endif; ?>
    </div>

    <div class="btn-group d-flex justify-content-center">
        <a href="dashboard.php" class="btn btn-primary">← Back to Dashboard</a>
        <a href="add_skill.php" class="btn btn-secondary">✏️ Manage Skills</a>
        <a href="profile.php" class="btn btn-warning">✏️ Edit Profile</a>
    </div>
</div>

</body>
</html>
