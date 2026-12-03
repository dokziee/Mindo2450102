<?php
require_once "db.php";

$pdo = getPDO();
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["student_name"] ?? "");
    $year = (int) ($_POST["year_level"] ?? 0);
    $email = trim($_POST["email"] ?? "");

    if ($name === "" || $year < 1 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter valid student information.";
    } else {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO students
                (student_name, year_level, email)
                VALUES (:name, :year, :email)"
            );

            $stmt->execute([
                ":name" => $name,
                ":year" => $year,
                ":email" => $email
            ]);

            header("Location: students.php");
            exit;

        } catch (PDOException $e) {
            $error = "Could not add student. Check whether the email already exists.";
        }
    }
}
?>

<h2>Add Student</h2>

<p><?= htmlspecialchars($error) ?></p>

<form method="POST">
    <input type="text" name="student_name" placeholder="Student Name" required>
    <br><br>

    <input type="number" name="year_level" placeholder="Year Level" min="1" required>
    <br><br>

    <input type="email" name="email" placeholder="Email" required>
    <br><br>

    <button type="submit">Save Student</button>
</form>