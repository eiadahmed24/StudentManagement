<?php

session_start();

require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $department = trim($_POST['department']);

    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare(
        "INSERT INTO students (user_id, name, email, department)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "isss",
        $user_id,
        $name,
        $email,
        $department
    );

    if ($stmt->execute()) {

        header("Location: ../students.php");
        exit();

    } else {

        echo "Error adding student: " . $stmt->error;

    }

    $stmt->close();
}

?>