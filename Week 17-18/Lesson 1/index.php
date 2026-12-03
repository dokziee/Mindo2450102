<?php

require_once "db.php";

$stmt = $pdo->query("SELECT * FROM users ORDER BY id ASC");
$users = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshClone - Users</title>
    <meta name="description" content="Simple PHP and MySQL user management project.">
</head>
<body>

    <h1>USER LISTS</h1>

    <?php foreach ($users as $user): ?>

        <div>
            <h2><?= htmlspecialchars($user['name']) ?></h2>
            <p><?= htmlspecialchars($user['email']) ?></p>
        </div>

    <?php endforeach; ?>

</body>
</html>