<?php
require "db.php";

$error = "";

$name = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid name and email.";
    } else {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO students (student_name, email)
                 VALUES (?, ?)"
            );

            $stmt->execute([$name, $email]);

            header("Location: student.php?id=" . $pdo->lastInsertId());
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
    <title>Add Student</title>
</head>
<body>

<h2>Add Student</h2>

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

    <button type="submit">Save Student</button>

</form>

<a href="students.php">Back</a>

</body>
</html>