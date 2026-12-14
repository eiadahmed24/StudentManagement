<?php

session_start();

require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get students from database
$stmt = $conn->prepare(
    "SELECT * FROM students WHERE user_id = ?"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$edit_student = null;

if (isset($_GET['edit'])) {

    $student_id = (int) $_GET['edit'];

    $edit_stmt = $conn->prepare(
        "SELECT * FROM students WHERE id = ? AND user_id = ?"
    );

    $edit_stmt->bind_param("ii", $student_id, $user_id);

    $edit_stmt->execute();

    $edit_result = $edit_stmt->get_result();

    $edit_student = $edit_result->fetch_assoc();

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="dashboard">

        <header>
            <h1>Student Management System</h1>

            <div>
                Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                <a href="logout.php">Logout</a>
            </div>
        </header>

        <h2>Add New Student</h2>

        <form action="actions/add.php" method="POST">

            <input type="text" name="name" placeholder="Student Name" required>

            <input type="email" name="email" placeholder="Student Email" required>

            <input type="text" name="department" placeholder="Department" required>

            <button type="submit">Add Student</button>

        </form>

        <?php if ($edit_student): ?>

    <h2>Edit Student</h2>

    <form action="actions/update.php" method="POST">

        <input type="hidden" name="id"
            value="<?php echo $edit_student['id']; ?>">

        <input type="text" name="name"
            value="<?php echo htmlspecialchars($edit_student['name']); ?>"
            required>

        <input type="email" name="email"
            value="<?php echo htmlspecialchars($edit_student['email']); ?>"
            required>

        <input type="text" name="department"
            value="<?php echo htmlspecialchars($edit_student['department']); ?>"
            required>

        <button type="submit">Update Student</button>

    </form>

<?php endif; ?>

        <h2>Students List</h2>

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php while ($student = $result->fetch_assoc()): ?>

                    <tr>

                        <td><?php echo $student['id']; ?></td>

                        <td><?php echo htmlspecialchars($student['name']); ?></td>

                        <td><?php echo htmlspecialchars($student['email']); ?></td>

                        <td><?php echo htmlspecialchars($student['department']); ?></td>

                        <td>

                            <a href="students.php?edit=<?php echo $student['id']; ?>">
                                Edit
                            </a>

                            <form action="actions/delete.php" method="POST"
                                onsubmit="return confirm('Are you sure?');">

                                <input type="hidden" name="id"
                                    value="<?php echo $student['id']; ?>">

                                <button type="submit">Delete</button>

                            </form>

                        </td>

                    </tr>

                <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</body>
</html>

<?php
$stmt->close();
?>