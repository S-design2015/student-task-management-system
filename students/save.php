<?php

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");

$errors = [];


// Required validation

if ($name === "") {
    $errors[] = "Name is required.";
}


// Email validation

if ($email === "") {

    $errors[] = "Email is required.";

} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $errors[] = "Please enter a valid email address.";

}


// Duplicate email check

if (empty($errors)) {

    if ($id) {

        $stmt = $pdo->prepare("
            SELECT id
            FROM students
            WHERE email = ?
            AND id != ?
        ");

        $stmt->execute([
            $email,
            $id
        ]);

    } else {

        $stmt = $pdo->prepare("
            SELECT id
            FROM students
            WHERE email = ?
        ");

        $stmt->execute([
            $email
        ]);
    }


    if ($stmt->fetch()) {
        $errors[] = "Email address already exists.";
    }
}


// Display validation errors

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


// UPDATE

if ($id) {

    $stmt = $pdo->prepare("
        UPDATE students
        SET name = ?, email = ?
        WHERE id = ?
    ");

    $stmt->execute([
        $name,
        $email,
        $id
    ]);


// INSERT

} else {

    $stmt = $pdo->prepare("
        INSERT INTO students (name, email)
        VALUES (?, ?)
    ");

    $stmt->execute([
        $name,
        $email
    ]);
}


header("Location: index.php");

exit;