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
    $stmt = $pdo->prepare("SELECT id, product_name, category, price, stock FROM products WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $record = $stmt->fetch();
}
if (!$record) {
    http_response_code(404);
}
$values = [
    'product_name' => '',
    'category' => '',
    'price' => '',
    'stock' => '',
];
if ($record) {
    $values = [
        'product_name' => (string)$record['product_name'],
        'category' => (string)$record['category'],
        'price' => (string)$record['price'],
        'stock' => (string)$record['stock'],
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $record) {
    foreach ($values as $key => $unused) {
        $values[$key] = trim($_POST[$key] ?? '');
    }
    if ($values['product_name'] === '') $errors[] = 'Product Name is required.';
    if ($values['category'] === '') $errors[] = 'Category is required.';
    if ($values['price'] === '') $errors[] = 'Price is required.';
    if ($values['stock'] === '') $errors[] = 'Stock Quantity is required.';
    if (!preg_match('/^(?:0|[1-9][0-9]*)(?:\.[0-9]{1,2})?$/', $values['price'])) {
        $errors[] = 'Price must be zero or greater and have at most two decimal places.';
    }
    if (!preg_match('/^(0|[1-9][0-9]*)$/', $values['stock'])) {
        $errors[] = 'Stock must be a whole number greater than or equal to zero.';
    }
    if (!$errors) {
        $stmt = $pdo->prepare("UPDATE products SET product_name = :product_name, category = :category, price = :price, stock = :stock WHERE id = :id");
        $stmt->execute(['product_name' => $values['product_name'], 'category' => $values['category'], 'price' => $values['price'], 'stock' => $values['stock'], 'id' => $id]);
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
            <label for="product_name">Product Name:</label>
            <input type="text" id="product_name" name="product_name" value="<?= htmlspecialchars((string)$values['product_name'], ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required><br><br>
            <label for="category">Category:</label>
            <input type="text" id="category" name="category" value="<?= htmlspecialchars((string)$values['category'], ENT_QUOTES, 'UTF-8') ?>" maxlength="50" required><br><br>
            <label for="price">Price:</label>
            <input type="number" id="price" name="price" value="<?= htmlspecialchars((string)$values['price'], ENT_QUOTES, 'UTF-8') ?>" min="0" step="0.01" required><br><br>
            <label for="stock">Stock Quantity:</label>
            <input type="number" id="stock" name="stock" value="<?= htmlspecialchars((string)$values['stock'], ENT_QUOTES, 'UTF-8') ?>" min="0" step="1" required><br><br>
            <button type="submit">Save Changes</button>
        </form>
        <p><a class="btn btn-light" href="index.php">Back / Cancel</a></p>
    <?php endif; ?>
</body>

</html>