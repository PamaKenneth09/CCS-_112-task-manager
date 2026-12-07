<?php
require_once 'db.php';

$stmt = $pdo->query("SELECT id, title, description, priority, due_date, status, created_at FROM tasks ORDER BY created_at DESC");
$tasks = $stmt->fetchAll();

function priorityBadge(string $priority): string {
    return match ($priority) {
        'High' => 'bg-danger',
        'Medium' => 'bg-warning text-dark',
        default => 'bg-info text-dark',
    };
}

function statusBadge(string $status): string {
    return match ($status) {
        'Completed' => 'bg-success',
        'In Progress' => 'bg-primary',
        default => 'bg-secondary',
    };
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager - Saved Tasks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Task Manager</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link active" href="index.php">View Tasks</a>
            <a class="nav-link" href="create.php">Add New Task</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <div class="page-heading d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <p class="page-eyebrow mb-2">YOUR WORKSPACE</p>
            <h1 class="mb-1">Task List</h1>
            <p class="page-subtitle mb-0">Keep track of what matters and make progress every day.</p>
        </div>
        <a href="create.php" class="btn btn-primary">+ Add New Task</a>
    </div>

    <?php if (isset($_GET['success']) && $_GET['success'] === '1'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Task added successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php elseif (isset($_GET['updated']) && $_GET['updated'] === '1'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Task updated successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php elseif (isset($_GET['deleted']) && $_GET['deleted'] === '1'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Task deleted successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <?php if (empty($tasks)): ?>
                <div class="text-center py-5 px-3">
                    <p class="text-muted mb-3">No records found.</p>
                    <a href="create.php" class="btn btn-outline-primary btn-sm">Create your first task</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Priority</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th class="text-nowrap">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tasks as $task): ?>
                                <tr>
                                    <td><?= htmlspecialchars((string)$task['id'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($task['title'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="task-desc"><?= nl2br(htmlspecialchars($task['description'], ENT_QUOTES, 'UTF-8')) ?></td>
                                    <td>
                                        <span class="badge <?= priorityBadge($task['priority']) ?>">
                                            <?= htmlspecialchars($task['priority'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($task['due_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>
                                        <span class="badge <?= statusBadge($task['status']) ?>">
                                            <?= htmlspecialchars($task['status'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </td>
                                    <td class="text-muted small"><?= htmlspecialchars($task['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="text-nowrap">
                                        <a href="edit.php?id=<?= urlencode((string)$task['id']) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <form action="delete.php" method="POST" class="d-inline"
                                              onsubmit="return confirm('Delete this task?');">
                                            <input type="hidden" name="id" value="<?= htmlspecialchars((string)$task['id'], ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>