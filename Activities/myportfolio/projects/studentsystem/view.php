<?php
require_once 'config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = null;
if ($id) {
    $stmt = $pdo->prepare("SELECT id, student_number, full_name, email, course, year_level FROM students WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $record = $stmt->fetch();
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>View Record</title></head><body>
<?php if (!$record): ?><h1>Record not found</h1><p><a href="index.php">Back</a></p>
<?php else: ?>
<h1>Record Details</h1><p><strong>ID:</strong> <?= htmlspecialchars((string)$record['id'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Student Number:</strong> <?= htmlspecialchars((string)$record['student_number'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Full Name:</strong> <?= htmlspecialchars((string)$record['full_name'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Email Address:</strong> <?= htmlspecialchars((string)$record['email'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Course:</strong> <?= htmlspecialchars((string)$record['course'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Year Level:</strong> <?= htmlspecialchars((string)$record['year_level'], ENT_QUOTES, 'UTF-8') ?></p>
<p><a href="index.php">Back</a></p>
<?php endif; ?>
</body></html>
