
<?php

$conn = new PDO(
    "mysql:host=localhost;dbname=wst_demo;charset=utf8mb4",
    "root",
    ""
);

$results = [];
$search = "";

if (isset($_GET['search'])) {
    $search = $_GET['search'];

    // Vulnerable: user input is directly added to SQL
    $sql = "SELECT * FROM students1 WHERE name = '$search'";

    $stmt = $conn->query($sql);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Vulnerable Student Search</title>
</head>
<body>

    <h2>Vulnerable Student Search</h2>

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

    <?php foreach ($results as $student): ?>
        <p>
            <?= htmlspecialchars($student['name'], ENT_QUOTES, 'UTF-8') ?>
            -
            <?= htmlspecialchars($student['email'], ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endforeach; ?>

</body>
</html>
