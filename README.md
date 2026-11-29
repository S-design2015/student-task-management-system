# Student Task Management System

A PHP and MySQL-based Student Task Management System that allows an administrator to manage students and their assigned tasks.

## Requirements

Before running the project, make sure you have:

* PHP 8.2 or higher
* MySQL / MariaDB
* Apache Server
* XAMPP / WAMP / Laragon
* phpMyAdmin
* A modern web browser

## Project Setup

### 1. Download / Copy the Project

Copy the complete project folder into your local web server directory.

For XAMPP:

```text
C:\xampp\htdocs\
```

For example:

```text
C:\xampp\htdocs\student-task-management\
```

### 2. Start XAMPP

Open the XAMPP Control Panel and start:

* Apache
* MySQL

Make sure both services are running.

### 3. Create the Database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin/
```

Create a new database with the following name:

```text
student_task_management
```

### 4. Import the SQL Dump

In phpMyAdmin:

1. Select the `student_task_management` database.
2. Click **Import**.
3. Select the provided SQL dump file.
4. Click **Import** / **Go**.
5. Confirm that the following tables have been created:

```text
admins
students
tasks
```

The `tasks` table is related to the `students` table using a foreign key.

### 5. Configure Database Connection

Locate the project's database connection/configuration file.

Update the database credentials according to your local MySQL configuration.

Default XAMPP configuration:

```php
$host = "localhost";
$dbname = "student_task_management";
$username = "root";
$password = "";
```

Example PDO connection:

```php
<?php

$host = "localhost";
$dbname = "student_task_management";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
```

> If your MySQL installation uses a password for the `root` user, replace the empty password with your MySQL password.

## Database Credentials

| Setting           | Value                     |
| ----------------- | ------------------------- |
| Database Host     | `127.0.0.1`               |
| Database Port     | `3306`                    |
| Database Name     | `student_task_management` |
| Database Username | `root`                    |
| Database Password | Empty by default in XAMPP |
| Database Server   | MariaDB 10.4.32           |
| Character Set     | `utf8mb4`                 |

### Database Structure

The database contains three main tables:

```text
admins
students
tasks
```

### Relationship

```text
students
   |
   | 1
   |
   | many
   ↓
tasks
```

Each task belongs to a student through:

```text
tasks.student_id → students.id
```

Deleting a student will automatically delete their associated tasks because the foreign key uses:

```sql
ON DELETE CASCADE
```

## Default Admin Login

The SQL dump contains one administrator account:

```text
Username: Admin
```

The password is stored as a bcrypt hash in the database.

If the project documentation requires a known password, use the password that was configured when the admin account was created. Do not replace the stored hash with a plain-text password.

## Running the Application

After starting Apache and MySQL, open the project in your browser.

If your project folder is:

```text
C:\xampp\htdocs\student-task-management\
```

open:

```text
http://localhost/student-task-management/
```

If the admin login is located in an `admin` folder, use:

```text
http://localhost/student-task-management/admin/login.php
```

## Main Features

### Admin

The administrator can:

* Login securely
* View dashboard
* Add students
* View students
* Edit students
* Delete students
* Create tasks
* Assign tasks to students
* Edit tasks
* Delete tasks
* Track task status
* View task due dates

### Task Status

Tasks can have one of the following statuses:

```text
Pending
In Progress
Completed
```

## Sample Database Data

The SQL dump includes sample students such as:

```text
John Doe
Virat Kohli
Varun Singh
Bobby Doe
Alice Johnson
Bob Smith
Charlie Brown
```

It also contains sample tasks such as:

```text
Math Homework
Science Project
English Essay
History Assignment
Computer Lab
Sports Practice
Art Project
Music Class
Group Discussion
Final Exam Prep
```

## Troubleshooting

### Database Connection Failed

Check that:

1. MySQL is running in XAMPP.
2. The database name is exactly:

```text
student_task_management
```

3. The username is correct:

```text
root
```

4. The password matches your local MySQL configuration.
5. The database connection file contains the correct host and port.

### 404 / Page Not Found

Make sure the project is inside:

```text
C:\xampp\htdocs\
```

and that Apache is running.

Then verify the URL:

```text
http://localhost/your-project-folder/
```

### Access Denied for MySQL

If you receive an error such as:

```text
Access denied for user 'root'
```

check your MySQL username and password in the database configuration file.

## SQL Dump Information

The supplied SQL dump was generated using:

```text
phpMyAdmin: 5.2.1
MariaDB: 10.4.32
PHP: 8.2.12
Host: 127.0.0.1
Database: student_task_management
```

## Security Notes

For a production environment:

* Do not use the default `root` MySQL account.
* Use a dedicated database user.
* Store database credentials securely.
* Never store plain-text admin passwords.
* Use HTTPS.
* Validate and sanitize user input.
* Use prepared statements for database queries.
* Keep PHP, MySQL/MariaDB, and dependencies updated.