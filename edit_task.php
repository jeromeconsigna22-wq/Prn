<?php
include 'auth.php';
include 'db.php';

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$stmt = $db->prepare("SELECT * FROM tasks WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $user_id]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    die("Not allowed!");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_task = $_POST['task'];

    $stmt = $db->prepare("UPDATE tasks SET task = ? WHERE id = ? AND user_id = ?");
    $stmt->execute([$new_task, $id, $user_id]);

    header("Location: dashboard.php");
}
?>

<?php include 'header.php'; ?>
<div class="container d-flex align-items-center justify-content-center vh-100">
    <div class="auth-card">
        <h2 class="text-center mb-4 fw-bold">Edit Task</h2>
        <form method="POST">
            <div class="mb-4">
                <input type="text" name="task" class="form-control search-box py-2" value="<?= htmlspecialchars($task['task']) ?>" required>
            </div>
            <button class="btn btn-primary w-100 py-2 mb-3">Update Task</button>
            <a href="dashboard.php" class="btn btn-outline-secondary w-100">Cancel</a>
        </form>
    </div>
</div>
</body>
</html>