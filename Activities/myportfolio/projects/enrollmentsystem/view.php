<?php
require_once 'config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = null;
if ($id) {
    $stmt = $pdo->prepare("SELECT id, student_number, student_name, course_name, semester, status FROM enrollments WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $record = $stmt->fetch();
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>View Record</title></head><body>
<?php if (!$record): ?><h1>Record not found</h1><p><a href="index.php">Back</a></p>
<?php else: ?>
<h1>Record Details</h1><p><strong>ID:</strong> <?= htmlspecialchars((string)$record['id'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Student Number:</strong> <?= htmlspecialchars((string)$record['student_number'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Student Name:</strong> <?= htmlspecialchars((string)$record['student_name'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Course Name:</strong> <?= htmlspecialchars((string)$record['course_name'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Semester:</strong> <?= htmlspecialchars((string)$record['semester'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Enrollment Status:</strong> <?= htmlspecialchars((string)$record['status'], ENT_QUOTES, 'UTF-8') ?></p>
<p><a href="index.php">Back</a></p>
<?php endif; ?>
</body></html>
