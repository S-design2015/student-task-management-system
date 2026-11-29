<?php

require_once "../config/database.php";


if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: index.php");
    exit;

}


$id = filter_input(
    INPUT_POST,
    "id",
    FILTER_VALIDATE_INT
);

$status = trim($_POST["status"] ?? "");


$allowedStatuses = [
    "Pending",
    "In Progress",
    "Completed"
];


if (!$id || !in_array($status, $allowedStatuses, true)) {

    header("Location: index.php");
    exit;

}


$stmt = $pdo->prepare("
    UPDATE tasks
    SET status = ?
    WHERE id = ?
");

$stmt->execute([
    $status,
    $id
]);


header("Location: index.php");

exit;