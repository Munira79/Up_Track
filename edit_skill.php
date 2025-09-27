<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) exit;

$user_id = $_SESSION['user_id'];
$id = intval($_GET['id']);

// Fetch the skill
$stmt = $conn->prepare("SELECT * FROM skills WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$skill = $result->fetch_assoc();

if (!$skill) {
    echo "Skill not found.";
    exit;
}

// Update skill
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("UPDATE skills SET skill_name=?, status=? WHERE id=? AND user_id=?");
    $stmt->bind_param("ssii", $_POST['skill'], $_POST['status'], $id, $user_id);
    $stmt->execute();
    header("Location: profile_view.php");  // Redirect to profile view after update
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Skill - UpTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <a href="profile_view.php" class="btn btn-secondary mb-4">← Back to Profile</a>
    <h2>Edit Skill</h2>
    <form method="post" class="p-3 bg-light rounded shadow-sm" style="max-width: 400px;">
        <input type="text" name="skill" value="<?= htmlspecialchars($skill['skill_name']) ?>" required class="form-control mb-2">
        <select name="status" class="form-control mb-2">
            <option <?= $skill['status'] == 'Not Started' ? 'selected' : '' ?>>Not Started</option>
            <option <?= $skill['status'] == 'In Progress' ? 'selected' : '' ?>>In Progress</option>
            <option <?= $skill['status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
        </select>
        <button class="btn btn-primary">Update</button>
    </form>
</body>
</html>
