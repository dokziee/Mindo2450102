<?php
require "db.php";

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare(
    "SELECT * FROM students WHERE student_id = ?"
);
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    http_response_code(404);
    die("404 - Student not found.");
}

$error = "";

$name = $student['student_name'];
$email = $student['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid name and email.";
    } else {
        try {
            $stmt = $pdo->prepare(
                "UPDATE students
                 SET student_name = ?, email = ?
                 WHERE student_id = ?"
            );

            $stmt->execute([$name, $email, $id]);

            header("Location: student.php?id=" . $id);
            exit;

        } catch (PDOException $e) {
            if ($e->getCode() == "23000") {
                $error = "That email is already registered.";
            } else {
                $error = "Something went wrong.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h2>Edit Student</h2>

<p><?= htmlspecialchars($error) ?></p>

<form method="POST">

    <label>Name:</label>
    <input type="text" name="name"
           value="<?= htmlspecialchars($name) ?>" required>

    <br><br>

    <label>Email:</label>
    <input type="email" name="email"
           value="<?= htmlspecialchars($email) ?>" required>

    <br><br>

    <button type="submit">Update Student</button>

</form>

<a href="students.php">Back</a>

</body>
</html>