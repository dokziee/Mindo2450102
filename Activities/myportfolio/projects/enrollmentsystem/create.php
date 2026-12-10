<?php
require_once 'config.php';
$values = [
    'student_number' => '',
    'student_name' => '',
    'course_name' => '',
    'semester' => '',
    'status' => '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $unused) {
        $values[$key] = trim($_POST[$key] ?? '');
    }
    if ($values['student_number'] === '') $errors[] = 'Student Number is required.';
    if ($values['student_name'] === '') $errors[] = 'Student Name is required.';
    if ($values['course_name'] === '') $errors[] = 'Course Name is required.';
    if ($values['semester'] === '') $errors[] = 'Semester is required.';
    if ($values['status'] === '') $errors[] = 'Enrollment Status is required.';
    if (!in_array($values['status'], ['Enrolled', 'Dropped'], true)) {
        $errors[] = 'Choose a valid status: Enrolled or Dropped.';
    }
    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO enrollments (student_number, student_name, course_name, semester, status) VALUES (:student_number, :student_name, :course_name, :semester, :status)");
        $stmt->execute(['student_number' => $values['student_number'], 'student_name' => $values['student_name'], 'course_name' => $values['course_name'], 'semester' => $values['semester'], 'status' => $values['status']]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Enrollment Information System Record</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../projects.css">
</head>

<body>
    <div class="topbar"><a class="brand" href="../../index.php"><span class="brand-mark">A</span><span>mindo<span class="dot">.</span></span></a><a class="btn btn-light" href="../../projects.php">&larr; all projects</a></div>
    <h1>Add New Record</h1>
    <?php if ($errors): ?><ul><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul><?php endif; ?>
    <form method="post">
        <label for="student_number">Student Number:</label>
        <input type="text" id="student_number" name="student_number" value="<?= htmlspecialchars((string)$values['student_number'], ENT_QUOTES, 'UTF-8') ?>" maxlength="30" required><br><br>
        <label for="student_name">Student Name:</label>
        <input type="text" id="student_name" name="student_name" value="<?= htmlspecialchars((string)$values['student_name'], ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required><br><br>
        <label for="course_name">Course Name:</label>
        <input type="text" id="course_name" name="course_name" value="<?= htmlspecialchars((string)$values['course_name'], ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required><br><br>
        <label for="semester">Semester:</label>
        <input type="text" id="semester" name="semester" value="<?= htmlspecialchars((string)$values['semester'], ENT_QUOTES, 'UTF-8') ?>" maxlength="50" required><br><br>
        <label for="status">Enrollment Status:</label>
        <select id="status" name="status" required>
            <option value="">-- Select status --</option>
            <option value="Enrolled" <?= $values["status"] === "Enrolled" ? "selected" : "" ?>>Enrolled</option>
            <option value="Dropped" <?= $values["status"] === "Dropped" ? "selected" : "" ?>>Dropped</option>
        </select><br><br>
        <button type="submit">Save Record</button>
    </form>
    <p><a class="btn btn-light" href="index.php">Back / Cancel</a></p>
</body>

</html>