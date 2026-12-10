<?php
require_once 'config.php';
$errors = [];
$record = null;
$id = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
} else {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
}

if ($id) {
    $stmt = $pdo->prepare("SELECT id, student_number, student_name, course_name, semester, status FROM enrollments WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $record = $stmt->fetch();
}
if (!$record) {
    http_response_code(404);
}
$values = [
    'student_number' => '',
    'student_name' => '',
    'course_name' => '',
    'semester' => '',
    'status' => '',
];
if ($record) {
    $values = [
        'student_number' => (string)$record['student_number'],
        'student_name' => (string)$record['student_name'],
        'course_name' => (string)$record['course_name'],
        'semester' => (string)$record['semester'],
        'status' => (string)$record['status'],
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $record) {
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
        $stmt = $pdo->prepare("UPDATE enrollments SET student_number = :student_number, student_name = :student_name, course_name = :course_name, semester = :semester, status = :status WHERE id = :id");
        $stmt->execute(['student_number' => $values['student_number'], 'student_name' => $values['student_name'], 'course_name' => $values['course_name'], 'semester' => $values['semester'], 'status' => $values['status'], 'id' => $id]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Record</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../projects.css">
</head>

<body>
    <div class="topbar"><a class="brand" href="../../index.php"><span class="brand-mark">A</span><span>mindo<span class="dot">.</span></span></a><a class="btn btn-light" href="../../projects.php">&larr; all projects</a></div>
    <?php if (!$record): ?><h1>Record not found</h1>
        <p><a class="btn btn-light" href="index.php">Back</a></p>
    <?php else: ?>
        <h1>Edit Record</h1>
        <?php if ($errors): ?><ul><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul><?php endif; ?>
        <form method="post">
            <input type="hidden" name="id" value="<?= htmlspecialchars((string)$id, ENT_QUOTES, 'UTF-8') ?>">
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
            <button type="submit">Save Changes</button>
        </form>
        <p><a class="btn btn-light" href="index.php">Back / Cancel</a></p>
    <?php endif; ?>
</body>

</html>