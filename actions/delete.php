<?php

session_start();

require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = (int) $_POST['id'];

    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare(
        "DELETE FROM students
         WHERE id = ? AND user_id = ?"
    );

    $stmt->bind_param("ii", $id, $user_id);

    if ($stmt->execute()) {

        header("Location: ../students.php");
        exit();

    } else {

        echo "Delete failed: " . $stmt->error;

    }

    $stmt->close();
}

?>