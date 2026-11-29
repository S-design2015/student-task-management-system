<?php

require_once "../config/database.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: index.php");
    exit;
}


$stmt = $pdo->prepare("
    SELECT id, name, email
    FROM students
    WHERE id = ?
");

$stmt->execute([$id]);

$student = $stmt->fetch();


if (!$student) {
    die("Student not found.");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Student</title>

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

            <a href="index.php" class="btn btn-outline-light btn-sm">
                Students
            </a>

        </div>

    </nav>


    <div class="container mt-5">

        <div class="row justify-content-center">

            <div class="col-md-6">

                <div class="card">

                    <div class="card-body">

                        <h3 class="mb-4">
                            Edit Student
                        </h3>

                        <form
                            action="save.php"
                            method="POST">

                            <input
                                type="hidden"
                                name="id"
                                value="<?= htmlspecialchars($student['id']) ?>">


                            <div class="mb-3">

                                <label class="form-label">
                                    Name
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    value="<?= htmlspecialchars($student['name']) ?>"
                                    required>

                            </div>


                            <div class="mb-3">

                                <label class="form-label">
                                    Email
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    value="<?= htmlspecialchars($student['email']) ?>"
                                    required>

                            </div>


                            <button
                                type="submit"
                                class="btn btn-primary">
                                Update Student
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

</body>

</html>