<?php
require_once 'config.php';
$records = $pdo->query("SELECT id, title, author, category, copies FROM books ORDER BY id DESC")->fetchAll();
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><title>Library Information System</title></head><body>
<h1>Library Information System</h1>
<p><a href="create.php">Add New Record</a></p>
<?php if (!$records): ?>
<p>No records found.</p>
<?php else: ?>
<table border="1" cellpadding="6" cellspacing="0">
<thead><tr><th>ID</th><th>Book Title</th><th>Author</th><th>Category</th><th>Number of Copies</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($records as $record): ?>
<tr><td><?= h($record['id']) ?></td><td><?= htmlspecialchars((string)$record['title'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars((string)$record['author'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars((string)$record['category'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars((string)$record['copies'], ENT_QUOTES, 'UTF-8') ?></td>
<td><a href="view.php?id=<?= h($record['id']) ?>">View</a> |
<a href="edit.php?id=<?= h($record['id']) ?>">Edit</a> |
<a href="delete.php?id=<?= h($record['id']) ?>">Delete</a></td></tr>
<?php endforeach; ?>
</tbody></table>
<?php endif; ?>
</body></html>
