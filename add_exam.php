<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) exit;

$user_id = $_SESSION['user_id'];
$edit_id = isset($_GET['edit']) ? intval($_GET['edit']) : 0;

// Handle Add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_exam'])) {
    $stmt = $conn->prepare("INSERT INTO exams (user_id, subject_name, target_date, progress) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $_POST['subject'], $_POST['date'], $_POST['progress']);
    $stmt->execute();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM exams WHERE id=$id AND user_id=$user_id");
}

// Handle Edit Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_exam'])) {
    $stmt = $conn->prepare("UPDATE exams SET subject_name=?, target_date=?, progress=? WHERE id=? AND user_id=?");
    $stmt->bind_param("sssii", $_POST['subject'], $_POST['date'], $_POST['progress'], $_POST['id'], $user_id);
    $stmt->execute();
    header("Location: add_exam.php");
    exit;
}

// Fetch exams
$result = $conn->query("SELECT * FROM exams WHERE user_id=$user_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Exams - UpTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #f0f9ff, #ffffff);
            min-height: 100vh;
        }
        .progress-label {
            font-size: 0.9rem;
        }
    </style>
</head>
<body class="p-4">
    <a href="dashboard.php" class="btn btn-secondary mb-3">← Back to Dashboard</a>
    <h2 class="mb-4">📚 Manage Your Exams</h2>

    <!-- Add New Exam Form -->
    <form method="post" class="mb-4 p-3 bg-light rounded shadow-sm" style="max-width: 500px;">
        <h5>Add New Exam</h5>
        <input type="hidden" name="add_exam" value="1">
        <input type="text" name="subject" placeholder="Subject Name" required class="form-control mb-2">
        <input type="date" name="date" required class="form-control mb-2">
        <select name="progress" class="form-control mb-2">
            <option>Not Started</option>
            <option>In Progress</option>
            <option>Completed</option>
        </select>
        <button class="btn btn-primary">➕ Add Exam</button>
    </form>

    <!-- Exam Table -->
    <h4>📅 Your Exams</h4>
    <table class="table table-bordered table-hover mt-3">
        <thead class="table-dark">
            <tr>
                <th>Subject</th>
                <th>Date</th>
                <th>Status</th>
                <th>Countdown</th>
                <th>Progress</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <?php
                $badge = 'secondary'; $bar = 10;
                if ($row['progress'] == "In Progress") { $badge = "warning"; $bar = 50; }
                elseif ($row['progress'] == "Completed") { $badge = "success"; $bar = 100; }
                elseif ($row['progress'] == "Not Started") { $badge = "danger"; $bar = 0; }

                $days_left = (strtotime($row['target_date']) - time()) / (60 * 60 * 24);
                $countdown = $days_left >= 0 ? floor($days_left) . " days left" : "Overdue";
            ?>
            <?php if ($edit_id == $row['id']): ?>
                <!-- Edit Form Row -->
                <tr>
                    <form method="post">
                        <input type="hidden" name="update_exam" value="1">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <td><input type="text" name="subject" value="<?= $row['subject_name'] ?>" class="form-control"></td>
                        <td><input type="date" name="date" value="<?= $row['target_date'] ?>" class="form-control"></td>
                        <td>
                            <select name="progress" class="form-control">
                                <option <?= $row['progress'] == 'Not Started' ? 'selected' : '' ?>>Not Started</option>
                                <option <?= $row['progress'] == 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                                <option <?= $row['progress'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
                            </select>
                        </td>
                        <td colspan="3">
                            <button class="btn btn-success btn-sm">Save</button>
                            <a href="add_exam.php" class="btn btn-secondary btn-sm">Cancel</a>
                        </td>
                    </form>
                </tr>
            <?php else: ?>
                <!-- Normal Display Row -->
                <tr>
                    <td><?= htmlspecialchars($row['subject_name']) ?></td>
                    <td><?= date("F j, Y", strtotime($row['target_date'])) ?></td>
                    <td><span class="badge bg-<?= $badge ?>"><?= $row['progress'] ?></span></td>
                    <td><?= $countdown ?></td>
                    <td>
                        <div class="progress">
                            <div class="progress-bar bg-<?= $badge ?>" role="progressbar" style="width: <?= $bar ?>%;">
                                <?= $bar ?>%
                            </div>
                        </div>
                    </td>
                    <td>
                        <a href="add_exam.php?edit=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="add_exam.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this exam?')">Delete</a>
                    </td>
                </tr>
            <?php endif; ?>
        <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
