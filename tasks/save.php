<?php

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: index.php");
    exit;

}


/*
|--------------------------------------------------------------------------
| Get form data
|--------------------------------------------------------------------------
*/

$id = filter_input(
    INPUT_POST,
    "id",
    FILTER_VALIDATE_INT
);

$student_id = filter_input(
    INPUT_POST,
    "student_id",
    FILTER_VALIDATE_INT
);

$title = trim($_POST["title"] ?? "");

$description = trim($_POST["description"] ?? "");

$due_date = trim($_POST["due_date"] ?? "");

$status = trim($_POST["status"] ?? "Pending");


$errors = [];


/*
|--------------------------------------------------------------------------
| Required validation
|--------------------------------------------------------------------------
*/

if (!$student_id) {

    $errors[] = "Please select a student.";

}


if ($title === "") {

    $errors[] = "Task title is required.";

}


/*
|--------------------------------------------------------------------------
| Task title minimum length
|--------------------------------------------------------------------------
*/

if ($title !== "" && strlen($title) < 5) {

    $errors[] = "Task title must contain at least 5 characters.";

}


/*
|--------------------------------------------------------------------------
| Due date validation
|--------------------------------------------------------------------------
*/

if ($due_date === "") {

    $errors[] = "Due date is required.";

} else {

    $today = date("Y-m-d");

    if ($due_date < $today) {

        $errors[] = "Due date cannot be in the past.";

    }

}


/*
|--------------------------------------------------------------------------
| Status validation
|--------------------------------------------------------------------------
*/

$allowedStatuses = [
    "Pending",
    "In Progress",
    "Completed"
];

if (!in_array($status, $allowedStatuses, true)) {

    $errors[] = "Invalid task status.";

}


/*
|--------------------------------------------------------------------------
| Check student exists
|--------------------------------------------------------------------------
*/

if ($student_id && empty($errors)) {

    $stmt = $pdo->prepare("
        SELECT id
        FROM students
        WHERE id = ?
    ");

    $stmt->execute([$student_id]);

    if (!$stmt->fetch()) {

        $errors[] = "Selected student does not exist.";

    }

}


/*
|--------------------------------------------------------------------------
| Show errors
|--------------------------------------------------------------------------
*/

if (!empty($errors)) {

    echo "<h3>Validation Errors:</h3>";

    echo "<ul>";

    foreach ($errors as $error) {

        echo "<li>" . htmlspecialchars($error) . "</li>";

    }

    echo "</ul>";

    echo '<a href="index.php">Go Back</a>';

    exit;

}


/*
|--------------------------------------------------------------------------
| UPDATE task
|--------------------------------------------------------------------------
*/

if ($id) {

    $stmt = $pdo->prepare("
        UPDATE tasks
        SET
            student_id = ?,
            title = ?,
            description = ?,
            due_date = ?,
            status = ?
        WHERE id = ?
    ");

    $stmt->execute([
        $student_id,
        $title,
        $description,
        $due_date,
        $status,
        $id
    ]);

}


/*
|--------------------------------------------------------------------------
| INSERT task
|--------------------------------------------------------------------------
*/

else {

    $stmt = $pdo->prepare("
        INSERT INTO tasks
        (
            student_id,
            title,
            description,
            due_date,
            status
        )
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $student_id,
        $title,
        $description,
        $due_date,
        $status
    ]);

}


header("Location: index.php");

exit;