<?php
session_start();
require_once("../includes/auth.php"); // ensures only logged-in admins can access
require_once("../config/database.php"); // PDO connection

// Fetch counts for quick stats
try {
    $studentCount = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
    $taskCount    = $pdo->query("SELECT COUNT(*) FROM tasks")->fetchColumn();
} catch (PDOException $e) {
    $studentCount = $taskCount = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        header {
            background: #2c3e50;
            color: #fff;
            padding: 15px;
            text-align: center;
        }
        nav {
            background: #34495e;
            padding: 10px;
            text-align: center;
        }
        nav a {
            color: #ecf0f1;
            margin: 0 15px;
            text-decoration: none;
            font-weight: bold;
        }
        nav a:hover {
            color: #1abc9c;
        }
        .container {
            padding: 20px;
        }
        .stats {
            display: flex;
            gap: 20px;
            margin-top: 20px;
        }
        .card {
            flex: 1;
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .card h2 {
            margin: 0;
            font-size: 2em;
            color: #2c3e50;
        }
        .card p {
            margin: 5px 0 0;
            color: #7f8c8d;
        }
    </style>
</head>
<body>
    <header>
        <h1>Admin Dashboard</h1>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</p>
    </header>

    <nav>
        <a href="../students/index.php">Manage Students</a>
        <a href="../tasks/index.php">Manage Tasks</a>
        <a href="register.php">Register Admin</a>
        <a href="logout.php">Logout</a>
    </nav>

    <div class="container">
        <h2>Quick Stats</h2>
        <div class="stats">
            <div class="card">
                <h2><?php echo $studentCount; ?></h2>
                <p>Total Students</p>
            </div>
            <div class="card">
                <h2><?php echo $taskCount; ?></h2>
                <p>Total Tasks</p>
            </div>
        </div>
    </div>
</body>
</html>
