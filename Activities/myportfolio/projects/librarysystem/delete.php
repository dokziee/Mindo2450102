<?php
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
} else {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
}
$record = null;
if ($id) {
    $stmt = $pdo->prepare("SELECT id, title, author, category, copies FROM books WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $record = $stmt->fetch();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $record && ($_POST['confirm'] ?? '') === 'yes') {
    $stmt = $pdo->prepare("DELETE FROM books WHERE id = :id");
    $stmt->execute(['id' => $id]);
    header('Location: index.php');
    exit;
}
if (!$record) http_response_code(404);
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Delete Record</title></head><body>
<?php if (!$record): ?><h1>Record not found</h1><p><a href="index.php">Back</a></p>
<?php else: ?>
<h1>Confirm Deletion</h1><p>Are you sure you want to delete this record?</p>
<p>Book Title: <?= htmlspecialchars((string)$record['title'], ENT_QUOTES, 'UTF-8') ?> | Author: <?= htmlspecialchars((string)$record['author'], ENT_QUOTES, 'UTF-8') ?> | Category: <?= htmlspecialchars((string)$record['category'], ENT_QUOTES, 'UTF-8') ?> | Number of Copies: <?= htmlspecialchars((string)$record['copies'], ENT_QUOTES, 'UTF-8') ?></p>
<form method="post">
<input type="hidden" name="id" value="<?= htmlspecialchars((string)$id, ENT_QUOTES, 'UTF-8') ?>">
<input type="hidden" name="confirm" value="yes">
<button type="submit">Confirm Delete</button>
</form>
<p><a href="index.php">Cancel</a></p>
<?php endif; ?>
</body></html>
