<?php
session_start();
require_once "../includes/auth.php";
require_once "../config/database.php";

// Pagination setup
$limit = 5; // tasks per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Search filter
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

// Fetch tasks with search + pagination
$sql = "
    SELECT
        tasks.id,
        tasks.title,
        tasks.description,
        tasks.due_date,
        tasks.status,
        tasks.created_at,
        students.name AS student_name
    FROM tasks
    INNER JOIN students ON tasks.student_id = students.id
    WHERE tasks.title LIKE :search OR tasks.description LIKE :search OR students.name LIKE :search
    ORDER BY tasks.id DESC
    LIMIT :limit OFFSET :offset
";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(":search", "%$search%", PDO::PARAM_STR);
$stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
$stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
$stmt->execute();
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Count total for pagination
$countStmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM tasks 
    INNER JOIN students ON tasks.student_id = students.id
    WHERE tasks.title LIKE :search OR tasks.description LIKE :search OR students.name LIKE :search
");
$countStmt->bindValue(":search", "%$search%", PDO::PARAM_STR);
$countStmt->execute();
$totalTasks = $countStmt->fetchColumn();
$totalPages = ceil($totalTasks / $limit);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tasks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="../index.php">Student Task Management</a>
        <div>
            <a href="../index.php" class="btn btn-outline-light btn-sm">Dashboard</a>
            <a href="../students/index.php" class="btn btn-outline-light btn-sm">Students</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Tasks</h2>
        <a href="create.php" class="btn btn-primary">+ Create Task</a>
    </div>

    <!-- Search Form -->
    <form method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search tasks..." value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-outline-secondary" type="submit">Search</button>
        </div>
    </form>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>S.No.</th>
                            <th>Student</th>
                            <th>Task Title</th>
                            <th>Description</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (count($tasks) > 0): ?>
                        <?php foreach ($tasks as $index => $task): ?>
                            <tr>
                                <td><?= ($offset + $index + 1) ?></td>
                                <td><?= htmlspecialchars($task['student_name']) ?></td>
                                <td><?= htmlspecialchars($task['title']) ?></td>
                                <td><?= htmlspecialchars($task['description']) ?></td>
                                <td><?= htmlspecialchars($task['due_date']) ?></td>
                                <td>
                                    <?php if ($task['status'] === 'Pending'): ?>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    <?php elseif ($task['status'] === 'In Progress'): ?>
                                        <span class="badge bg-primary">In Progress</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Completed</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="edit.php?id=<?= htmlspecialchars($task['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="delete.php?id=<?= htmlspecialchars($task['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this task?');">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center">No tasks found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <nav>
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        </div>
    </div>
</div>
</body>
</html>
