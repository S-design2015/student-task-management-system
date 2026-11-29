<?php

require_once "../config/database.php";

$stmt = $pdo->prepare("
    SELECT id, name, email, created_at
    FROM students
    ORDER BY id DESC
");

$stmt->execute();

$students = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Students</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="../assets/css/style.css">

</head>

<body>

    <nav class="navbar navbar-dark bg-dark">

        <div class="container">

            <a class="navbar-brand" href="../index.php">
                Student Task Management
            </a>

            <a href="../index.php" class="btn btn-outline-light btn-sm">
                Dashboard
            </a>

        </div>

    </nav>


    <div class="container mt-5">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2>
                Students
            </h2>

            <a href="create.php" class="btn btn-primary">
                + Add Student
            </a>

        </div>


        <div class="card">

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover">

                        <thead class="table-dark">

                            <tr>

                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Created At</th>
                                <th>Actions</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php if (count($students) > 0): ?>

                                <?php foreach ($students as $index => $student): ?>

                                    <tr>

                                        <td>
                                            <?= $index + 1 ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($student['name']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($student['email']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($student['created_at']) ?>
                                        </td>

                                        <td>

                                            <a
                                                href="edit.php?id=<?= htmlspecialchars($student['id']) ?>"
                                                class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <a
                                                href="delete.php?id=<?= htmlspecialchars($student['id']) ?>"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete this student?');">
                                                Delete
                                            </a>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>

                                    <td colspan="5" class="text-center">
                                        No students found.
                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</body>

</html>