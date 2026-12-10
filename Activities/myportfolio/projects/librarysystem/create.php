<?php
require_once 'config.php';
$values = [
    'title' => '',
    'author' => '',
    'category' => '',
    'copies' => '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $unused) {
        $values[$key] = trim($_POST[$key] ?? '');
    }
    if ($values['title'] === '') $errors[] = 'Book Title is required.';
    if ($values['author'] === '') $errors[] = 'Author is required.';
    if ($values['category'] === '') $errors[] = 'Category is required.';
    if ($values['copies'] === '') $errors[] = 'Number of Copies is required.';
    if (!preg_match('/^(0|[1-9][0-9]*)$/', $values['copies'])) {
        $errors[] = 'Copies must be a whole number greater than or equal to zero.';
    }
    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO books (title, author, category, copies) VALUES (:title, :author, :category, :copies)");
        $stmt->execute(['title' => $values['title'], 'author' => $values['author'], 'category' => $values['category'], 'copies' => $values['copies']]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Library Information System Record</title>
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
        <label for="title">Book Title:</label>
        <input type="text" id="title" name="title" value="<?= htmlspecialchars((string)$values['title'], ENT_QUOTES, 'UTF-8') ?>" maxlength="150" required><br><br>
        <label for="author">Author:</label>
        <input type="text" id="author" name="author" value="<?= htmlspecialchars((string)$values['author'], ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required><br><br>
        <label for="category">Category:</label>
        <input type="text" id="category" name="category" value="<?= htmlspecialchars((string)$values['category'], ENT_QUOTES, 'UTF-8') ?>" maxlength="50" required><br><br>
        <label for="copies">Number of Copies:</label>
        <input type="number" id="copies" name="copies" value="<?= htmlspecialchars((string)$values['copies'], ENT_QUOTES, 'UTF-8') ?>" min="0" step="1" required><br><br>
        <button type="submit">Save Record</button>
    </form>
    <p><a class="btn btn-light" href="index.php">Back / Cancel</a></p>
</body>

</html>