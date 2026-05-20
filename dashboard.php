<?php
include 'auth.php';
include 'db.php';

$user_id = $_SESSION['user_id'];

$filter = $_GET['filter'] ?? 'all';
$search = $_GET['search'] ?? '';

$query = "SELECT * FROM tasks WHERE user_id = ?";
$params = [$user_id];

if ($filter === 'completed') {
    $query .= " AND status = 'completed'";
} elseif ($filter === 'pending') {
    $query .= " AND status = 'pending'";
}

if (!empty($search)) {
    $query .= " AND task LIKE ?";
    $params[] = "%$search%";
}

$query .= " ORDER BY created_at DESC";

$stmt = $db->prepare($query);
$stmt->execute($params);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'header.php'; ?>

<nav class="navbar navbar-custom py-3 mb-4">
    <div class="container">
        <span class="navbar-brand fw-bold text-white">ProTask</span>
        <div class="d-flex align-items-center">
            <a href="logout.php" class="btn btn-sm btn-outline-danger">Logout</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-md-flex justify-content-between align-items-center mb-4">
                <div class="filters mb-3 mb-md-0">
                    <a href="?filter=all" class="filter-link <?= $filter == 'all' ? 'active' : '' ?>">All</a>
                    <a href="?filter=pending" class="filter-link <?= $filter == 'pending' ? 'active' : '' ?>">Pending</a>
                    <a href="?filter=completed" class="filter-link <?= $filter == 'completed' ? 'active' : '' ?>">Completed</a>
                </div>
                <form action="" method="GET" class="w-md-50">
                    <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
                    <input type="text" name="search" class="form-control search-box" placeholder="Search tasks..." value="<?= htmlspecialchars($search) ?>">
                </form>
            </div>

            <div id="taskList">
                <?php if (empty($tasks)): ?>
                    <div class="text-center py-5">
                        <p class="text-muted">No tasks found. Click the + to start!</p>
                    </div>
                <?php endif; ?>

                <?php foreach ($tasks as $task): ?>
                    <div class="card-task d-flex align-items-center justify-content-between <?= 'task-'.$task['status'] ?>">
                        <div class="d-flex align-items-center overflow-hidden">
                            <a href="toggle_task.php?id=<?= $task['id'] ?>" class="text-decoration-none me-3">
                                <i class="<?= $task['status'] == 'completed' ? 'fas fa-check-circle text-success' : 'far fa-circle text-muted' ?> fa-lg"></i>
                            </a>
                            <span class="text-truncate <?= $task['status'] == 'completed' ? 'task-completed' : '' ?>">
                                <?= htmlspecialchars($task['task']) ?>
                            </span>
                        </div>
                        <div class="ms-3 d-flex gap-2">
                            <a href="edit_task.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-outline-custom border-0"><i class="fas fa-edit"></i></a>
                            <a href="delete_task.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Delete task?')"><i class="fas fa-trash"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<button class="floating-btn" data-bs-toggle="modal" data-bs-target="#addTaskModal">
    <i class="fas fa-plus"></i>
</button>

<div class="modal fade" id="addTaskModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <form action="add_task.php" method="POST">
                <div class="modal-body p-4">
                    <h5 class="mb-4">New Task</h5>
                    <input type="text" name="task" class="form-control search-box mb-3" placeholder="What needs to be done?" required autofocus>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-link text-muted" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4">Add Task</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>