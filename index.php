<?php

require_once "config/database.php";

$studentCount = $pdo
    ->query("SELECT COUNT(*) FROM students")
    ->fetchColumn();

$taskCount = $pdo
    ->query("SELECT COUNT(*) FROM tasks")
    ->fetchColumn();

$pendingCount = $pdo
    ->query("SELECT COUNT(*) FROM tasks WHERE status = 'Pending'")
    ->fetchColumn();

$completedCount = $pdo
    ->query("SELECT COUNT(*) FROM tasks WHERE status = 'Completed'")
    ->fetchColumn();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Task Management</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="assets/css/style.css">

</head>

<body>

    <nav class="navbar navbar-dark bg-dark">

        <div class="container">

            <a class="navbar-brand" href="index.php">
                Student Task Management
            </a>

            <div>

                <a href="students/index.php" class="btn btn-outline-light btn-sm">
                    Students
                </a>

                <a href="tasks/index.php" class="btn btn-outline-light btn-sm">
                    Tasks
                </a>

            </div>

        </div>

    </nav>


    <div class="container mt-5">

        <h2 class="page-title">
            Dashboard
        </h2>


        <div class="row g-4">

            <div class="col-md-3">

                <div class="dashboard-card">

                    <h5>Total Students</h5>

                    <div class="dashboard-number">
                        <?= htmlspecialchars($studentCount) ?>
                    </div>

                </div>

            </div>


            <div class="col-md-3">

                <div class="dashboard-card">

                    <h5>Total Tasks</h5>

                    <div class="dashboard-number">
                        <?= htmlspecialchars($taskCount) ?>
                    </div>

                </div>

            </div>


            <div class="col-md-3">

                <div class="dashboard-card">

                    <h5>Pending Tasks</h5>

                    <div class="dashboard-number">
                        <?= htmlspecialchars($pendingCount) ?>
                    </div>

                </div>

            </div>


            <div class="col-md-3">

                <div class="dashboard-card">

                    <h5>Completed Tasks</h5>

                    <div class="dashboard-number">
                        <?= htmlspecialchars($completedCount) ?>
                    </div>

                </div>

            </div>

        </div>


        <div class="mt-5">

            <a href="students/create.php" class="btn btn-primary">
                + Add Student
            </a>

            <a href="tasks/create.php" class="btn btn-success">
                + Create Task
            </a>

        </div>

    </div>


    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>