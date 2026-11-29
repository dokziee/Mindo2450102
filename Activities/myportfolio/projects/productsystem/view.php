<?php
require_once 'config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = null;
if ($id) {
    $stmt = $pdo->prepare("SELECT id, product_name, category, price, stock FROM products WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $record = $stmt->fetch();
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>View Record</title></head><body>
<?php if (!$record): ?><h1>Record not found</h1><p><a href="index.php">Back</a></p>
<?php else: ?>
<h1>Record Details</h1><p><strong>ID:</strong> <?= htmlspecialchars((string)$record['id'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Product Name:</strong> <?= htmlspecialchars((string)$record['product_name'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Category:</strong> <?= htmlspecialchars((string)$record['category'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Price:</strong> <?= number_format((float)$record['price'], 2) ?></p>
<p><strong>Stock Quantity:</strong> <?= htmlspecialchars((string)$record['stock'], ENT_QUOTES, 'UTF-8') ?></p>
<p><a href="index.php">Back</a></p>
<?php endif; ?>
</body></html>
