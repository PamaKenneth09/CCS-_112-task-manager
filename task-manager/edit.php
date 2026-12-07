<?php
require_once 'db.php';

$errors = [];
$allowed_priorities = ['Low', 'Medium', 'High'];
$allowed_statuses = ['Pending', 'In Progress', 'Completed'];

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
}

if (!$id || $id < 1) {
    header('Location: index.php?error=' . urlencode('Invalid task ID.'));
    exit;
}

$stmt = $pdo->prepare('SELECT id, title, description, priority, due_date, status FROM tasks WHERE id = :id');
$stmt->execute([':id' => $id]);
$task = $stmt->fetch();

if (!$task) {
    header('Location: index.php?error=' . urlencode('Task not found.'));
    exit;
}

$title = $task['title'];
$description = $task['description'];
$priority = $task['priority'];
$due_date = $task['due_date'];
$status = $task['status'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $priority = $_POST['priority'] ?? '';
    $due_date = trim($_POST['due_date'] ?? '');
    $status = $_POST['status'] ?? '';

    if ($title === '') {
        $errors[] = 'Task title is required.';
    } elseif (strlen($title) > 150) {
        $errors[] = 'Task title must be 150 characters or fewer.';
    }

    if ($description === '') {
        $errors[] = 'Task description is required.';
    }

    if (!in_array($priority, $allowed_priorities, true)) {
        $errors[] = 'Please select a valid priority level.';
    }

    if ($due_date === '') {
        $errors[] = 'Due date is required.';
    } else {
        $date_obj = DateTime::createFromFormat('Y-m-d', $due_date);
        if (!$date_obj || $date_obj->format('Y-m-d') !== $due_date) {
            $errors[] = 'Due date must be a valid date (YYYY-MM-DD).';
        }
    }

    if (!in_array($status, $allowed_statuses, true)) {
        $errors[] = 'Please select a valid task status.';
    }

    if (empty($errors)) {
        $sql = 'UPDATE tasks
                SET title = :title, description = :description, priority = :priority,
                    due_date = :due_date, status = :status
                WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':title' => $title,
            ':description' => $description,
            ':priority' => $priority,
            ':due_date' => $due_date,
            ':status' => $status,
            ':id' => $id,
        ]);

        header('Location: index.php?updated=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task - Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Task Manager</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="index.php">View Tasks</a>
            <a class="nav-link" href="create.php">Add New Task</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card form-card shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h4 mb-3">Edit Task</h2>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger" role="alert">
                            <strong>Please fix the following errors:</strong>
                            <ul class="mb-0 mt-2">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="edit.php">
                        <input type="hidden" name="id" value="<?= htmlspecialchars((string)$id, ENT_QUOTES, 'UTF-8') ?>">

                        <div class="mb-3">
                            <label for="title" class="form-label">Task Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title"
                                   value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="description" name="description" rows="3"
                                      required><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="priority" class="form-label">Priority <span class="text-danger">*</span></label>
                                <select class="form-select" id="priority" name="priority" required>
                                    <?php foreach ($allowed_priorities as $p): ?>
                                        <option value="<?= htmlspecialchars($p, ENT_QUOTES, 'UTF-8') ?>"
                                                <?= $priority === $p ? 'selected' : '' ?>><?= htmlspecialchars($p, ENT_QUOTES, 'UTF-8') ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="due_date" class="form-label">Due Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="due_date" name="due_date"
                                       value="<?= htmlspecialchars($due_date, ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="status" name="status" required>
                                    <?php foreach ($allowed_statuses as $s): ?>
                                        <option value="<?= htmlspecialchars($s, ENT_QUOTES, 'UTF-8') ?>"
                                                <?= $status === $s ? 'selected' : '' ?>><?= htmlspecialchars($s, ENT_QUOTES, 'UTF-8') ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-3">
                            <a href="index.php" class="btn btn-outline-secondary">Back to Tasks</a>
                            <button type="submit" class="btn btn-primary">Update Task</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
