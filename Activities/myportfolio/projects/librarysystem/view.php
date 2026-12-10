<?php
require_once 'config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = null;
if ($id) {
    $stmt = $pdo->prepare("SELECT id, title, author, category, copies FROM books WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $record = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>View Record</title>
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
        <h1>Record Details</h1>
        <p><strong>ID:</strong> <?= htmlspecialchars((string)$record['id'], ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Book Title:</strong> <?= htmlspecialchars((string)$record['title'], ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Author:</strong> <?= htmlspecialchars((string)$record['author'], ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Category:</strong> <?= htmlspecialchars((string)$record['category'], ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Number of Copies:</strong> <?= htmlspecialchars((string)$record['copies'], ENT_QUOTES, 'UTF-8') ?></p>
        <p><a class="btn btn-light" href="index.php">Back</a></p>
    <?php endif; ?>
</body>

</html>