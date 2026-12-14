<?php

session_start();

require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = (int) $_POST['id'];

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $department = trim($_POST['department']);

    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare(
        "UPDATE students
         SET name = ?, email = ?, department = ?
         WHERE id = ? AND user_id = ?"
    );

    $stmt->bind_param(
        "sssii",
        $name,
        $email,
        $department,
        $id,
        $user_id
    );

    if ($stmt->execute()) {

        header("Location: ../students.php");
        exit();

    } else {

        echo "Update failed: " . $stmt->error;

    }

    $stmt->close();
}

?>