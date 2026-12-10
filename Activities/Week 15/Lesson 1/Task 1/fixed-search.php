
<?php

$conn = new PDO(
    "mysql:host=localhost;dbname=wst_demo;charset=utf8mb4",
    "root",
    "",
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);

$results = [];
$search = "";

if (isset($_GET['search'])) {
    $search = $_GET['search'];

    // Fixed: use a prepared statement
    $sql = "SELECT * FROM students1 WHERE name = :name";

    $stmt = $conn->prepare($sql);
    $stmt->execute(['name' => $search]);

    $results = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Secure Student Search</title>
</head>
<body>

    <h2>Secure Student Search</h2>

    <form method="GET">
        <input
            type="text"
            name="search"
            placeholder="Enter student name"
            value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
        >
        <button type="submit">Search</button>
    </form>

    <h3>Search Results</h3>

    <?php if (count($results) > 0): ?>

        <?php foreach ($results as $student): ?>
            <p>
                <?= htmlspecialchars($student['name'], ENT_QUOTES, 'UTF-8') ?>
                -
                <?= htmlspecialchars($student['email'], ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endforeach; ?>

    <?php else: ?>

        <p>No students found.</p>

    <?php endif; ?>

</body>
</html>
