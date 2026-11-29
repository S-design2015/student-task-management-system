<?php

require_once "../config/database.php";


/*
|--------------------------------------------------------------------------
| Get task ID
|--------------------------------------------------------------------------
*/

$id = filter_input(
    INPUT_GET,
    "id",
    FILTER_VALIDATE_INT
);


if (!$id) {

    header("Location: index.php");
    exit;
}


/*

 Get task
 
*/

$stmt = $pdo->prepare("
    SELECT
        id,
        student_id,
        title,
        description,
        due_date,
        status
    FROM tasks
    WHERE id = ?
");

$stmt->execute([$id]);

$task = $stmt->fetch();


if (!$task) {

    die("Task not found.");
}


/*
|--------------------------------------------------------------------------
| Get students
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT id, name, email
    FROM students
    ORDER BY name ASC
");

$stmt->execute();

$students = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Edit Task</title>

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

            <a
                class="navbar-brand"
                href="../index.php">
                Student Task Management
            </a>

            <a
                href="index.php"
                class="btn btn-outline-light btn-sm">
                Tasks
            </a>

        </div>

    </nav>


    <div class="container mt-5">

        <div class="row justify-content-center">

            <div class="col-md-7">

                <div class="card">

                    <div class="card-body">

                        <h3 class="mb-4">
                            Edit Task
                        </h3>


                        <form
                            id="taskForm"
                            action="save.php"
                            method="POST">


                            <input
                                type="hidden"
                                name="id"
                                value="<?= htmlspecialchars($task['id']) ?>">


                            <!-- Student -->

                            <div class="mb-3">

                                <label
                                    for="student_id"
                                    class="form-label">
                                    Assign Student
                                </label>

                                <select
                                    name="student_id"
                                    id="student_id"
                                    class="form-select"
                                    required>

                                    <option value="">
                                        -- Select Student --
                                    </option>


                                    <?php foreach ($students as $student): ?>

                                        <option
                                            value="<?= htmlspecialchars($student['id']) ?>"
                                            <?= $student['id'] == $task['student_id'] ? 'selected' : '' ?>>

                                            <?= htmlspecialchars($student['name']) ?>
                                            -
                                            <?= htmlspecialchars($student['email']) ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>


                            <!-- Title -->

                            <div class="mb-3">

                                <label
                                    for="title"
                                    class="form-label">
                                    Task Title
                                </label>

                                <input
                                    type="text"
                                    name="title"
                                    id="title"
                                    class="form-control"
                                    minlength="5"
                                    value="<?= htmlspecialchars($task['title']) ?>"
                                    required>

                            </div>


                            <!-- Description -->

                            <div class="mb-3">

                                <label
                                    for="description"
                                    class="form-label">
                                    Description
                                </label>

                                <textarea
                                    name="description"
                                    id="description"
                                    class="form-control"
                                    rows="4"><?= htmlspecialchars($task['description']) ?></textarea>

                            </div>


                            <!-- Due Date -->

                            <div class="mb-3">

                                <label
                                    for="due_date"
                                    class="form-label">
                                    Due Date
                                </label>

                                <input
                                    type="date"
                                    name="due_date"
                                    id="due_date"
                                    class="form-control"
                                    value="<?= htmlspecialchars($task['due_date']) ?>"
                                    required>

                            </div>


                            <!-- Status -->

                            <div class="mb-3">

                                <label
                                    for="status"
                                    class="form-label">
                                    Status
                                </label>

                                <select
                                    name="status"
                                    id="status"
                                    class="form-select">

                                    <option
                                        value="Pending"
                                        <?= $task['status'] === 'Pending' ? 'selected' : '' ?>>
                                        Pending
                                    </option>

                                    <option
                                        value="In Progress"
                                        <?= $task['status'] === 'In Progress' ? 'selected' : '' ?>>
                                        In Progress
                                    </option>

                                    <option
                                        value="Completed"
                                        <?= $task['status'] === 'Completed' ? 'selected' : '' ?>>
                                        Completed
                                    </option>

                                </select>

                            </div>


                            <button
                                type="submit"
                                class="btn btn-primary">
                                Update Task
                            </button>


                            <a
                                href="index.php"
                                class="btn btn-secondary">
                                Cancel
                            </a>


                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <script src="../assets/js/validation.js"></script>

</body>

</html>