<?php

require_once "../config/database.php";

/*
Get all students for dropdown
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
        content="width=device-width, initial-scale=1.0"
    >

    <title>Create Task</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="../assets/css/style.css"
    >

</head>

<body>

<nav class="navbar navbar-dark bg-dark">

    <div class="container">

        <a
            class="navbar-brand"
            href="../index.php"
        >
            Student Task Management
        </a>

        <a
            href="index.php"
            class="btn btn-outline-light btn-sm"
        >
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
                        Create Task
                    </h3>


                    <?php if (count($students) === 0): ?>

                        <div class="alert alert-warning">

                            No students are available.

                            <a href="../students/create.php">
                                Add a student first.
                            </a>

                        </div>

                    <?php else: ?>


                        <form
                            id="taskForm"
                            action="save.php"
                            method="POST"
                        >


                            <!-- Student -->

                            <div class="mb-3">

                                <label
                                    for="student_id"
                                    class="form-label"
                                >
                                    Assign Student
                                </label>

                                <select
                                    name="student_id"
                                    id="student_id"
                                    class="form-select"
                                    required
                                >

                                    <option value="">
                                        -- Select Student --
                                    </option>


                                    <?php foreach ($students as $student): ?>

                                        <option
                                            value="<?= htmlspecialchars($student['id']) ?>"
                                        >
                                            <?= htmlspecialchars($student['name']) ?>
                                            -
                                            <?= htmlspecialchars($student['email']) ?>
                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>


                            <!-- Task Title -->

                            <div class="mb-3">

                                <label
                                    for="title"
                                    class="form-label"
                                >
                                    Task Title
                                </label>

                                <input
                                    type="text"
                                    name="title"
                                    id="title"
                                    class="form-control"
                                    minlength="5"
                                    required
                                >

                                <small class="text-muted">
                                    Minimum 5 characters.
                                </small>

                            </div>


                            <!-- Description -->

                            <div class="mb-3">

                                <label
                                    for="description"
                                    class="form-label"
                                >
                                    Description
                                </label>

                                <textarea
                                    name="description"
                                    id="description"
                                    class="form-control"
                                    rows="4"
                                ></textarea>

                            </div>


                            <!-- Due Date -->

                            <div class="mb-3">

                                <label
                                    for="due_date"
                                    class="form-label"
                                >
                                    Due Date
                                </label>

                                <input
                                    type="date"
                                    name="due_date"
                                    id="due_date"
                                    class="form-control"
                                    min="<?= date('Y-m-d') ?>"
                                    required
                                >

                            </div>


                            <!-- Status -->

                            <div class="mb-3">

                                <label
                                    for="status"
                                    class="form-label"
                                >
                                    Status
                                </label>

                                <select
                                    name="status"
                                    id="status"
                                    class="form-select"
                                >

                                    <option value="Pending">
                                        Pending
                                    </option>

                                    <option value="In Progress">
                                        In Progress
                                    </option>

                                    <option value="Completed">
                                        Completed
                                    </option>

                                </select>

                            </div>


                            <button
                                type="submit"
                                class="btn btn-primary"
                            >
                                Create Task
                            </button>


                            <a
                                href="index.php"
                                class="btn btn-secondary"
                            >
                                Cancel
                            </a>

                        </form>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

</div>


<script src="../assets/js/validation.js"></script>

</body>

</html>