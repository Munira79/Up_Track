<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Add skill
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $stmt = $conn->prepare("INSERT INTO skills (user_id, skill_name, status) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $_POST['skill'], $_POST['status']);
    $stmt->execute();
    header("Location: profile_view.php");  // Redirect to profile after adding
    exit;
}

// Delete skill
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM skills WHERE id=$id AND user_id=$user_id");
    header("Location: profile_view.php");  // Redirect to profile after deleting
    exit;
}

// Fetch skills
$result = $conn->query("SELECT * FROM skills WHERE user_id=$user_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Skills - UpTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #dfe9f3, #ffffff);
        }
    </style>
</head>
<body class="p-4">
    <a href="profile_view.php" class="btn btn-secondary mb-3 me-2">← Back to Profile</a>
    <a href="dashboard.php" class="btn btn-primary mb-3">← Back to Dashboard</a>

    <h2 class="mb-4">🛠️ Manage Your Skills</h2>

    <form method="post" class="mb-4 p-3 bg-light rounded shadow-sm" style="max-width: 500px;">
        <input type="hidden" name="add" value="1">
        <input type="text" name="skill" placeholder="Skill Name" required class="form-control mb-2">
        <select name="status" class="form-control mb-2">
            <option>Not Started</option>
            <option>In Progress</option>
            <option>Completed</option>
        </select>
        <button class="btn btn-success">➕ Add Skill</button>
    </form>

    <h4 class="mt-4">📋 Your Skills</h4>
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Skill</th>
                <th>Status</th>
                <th>Progress</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['skill_name']) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td>
                    <?php
                        $progress = 0;
                        $status = $row['status'];
                        if ($status === "In Progress") $progress = 50;
                        elseif ($status === "Completed") $progress = 100;
                    ?>
                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar 
                            <?= $progress == 100 ? 'bg-success' : ($progress == 50 ? 'bg-warning' : 'bg-secondary') ?>"
                            role="progressbar"
                            style="width: <?= $progress ?>%;" 
                            aria-valuenow="<?= $progress ?>" 
                            aria-valuemin="0" 
                            aria-valuemax="100">
                            <?= $progress ?>%
                        </div>
                    </div>
                </td>
                <td>
                    <a href="edit_skill.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="add_skill.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete this skill?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
