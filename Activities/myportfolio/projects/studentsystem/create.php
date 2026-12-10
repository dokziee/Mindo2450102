<?php
require_once 'config.php';
$values = [
    'student_number' => '',
    'full_name' => '',
    'email' => '',
    'course' => '',
    'year_level' => '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $unused) {
        $values[$key] = trim($_POST[$key] ?? '');
    }
    if ($values['student_number'] === '') $errors[] = 'Student Number is required.';
    if ($values['full_name'] === '') $errors[] = 'Full Name is required.';
    if ($values['email'] === '') $errors[] = 'Email Address is required.';
    if ($values['course'] === '') $errors[] = 'Course is required.';
    if ($values['year_level'] === '') $errors[] = 'Year Level is required.';
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    if (!in_array($values['year_level'], ['1', '2', '3', '4'], true)) {
        $errors[] = 'Year level must be 1, 2, 3, or 4.';
    }
    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO students (student_number, full_name, email, course, year_level) VALUES (:student_number, :full_name, :email, :course, :year_level)");
        $stmt->execute(['student_number' => $values['student_number'], 'full_name' => $values['full_name'], 'email' => $values['email'], 'course' => $values['course'], 'year_level' => $values['year_level']]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Student Information System Record</title>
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
        <label for="full_name">Full Name:</label>
        <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars((string)$values['full_name'], ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required><br><br>
        <label for="email">Email Address:</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars((string)$values['email'], ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required><br><br>
        <label for="course">Course:</label>
        <input type="text" id="course" name="course" value="<?= htmlspecialchars((string)$values['course'], ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required><br><br>
        <label for="year_level">Year Level:</label>
        <select id="year_level" name="year_level" required>
            <option value="">-- Select year level --</option>
            <option value="1" <?= $values["year_level"] === "1" ? "selected" : "" ?>>1</option>
            <option value="2" <?= $values["year_level"] === "2" ? "selected" : "" ?>>2</option>
            <option value="3" <?= $values["year_level"] === "3" ? "selected" : "" ?>>3</option>
            <option value="4" <?= $values["year_level"] === "4" ? "selected" : "" ?>>4</option>
        </select><br><br>
        <button type="submit">Save Record</button>
    </form>
    <p><a class="btn btn-light" href="index.php">Back / Cancel</a></p>
</body>

</html>