
<?php
require "auth.php";
require "db.php";

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $conn->prepare(
    "SELECT id, title FROM records WHERE user_id = ?"
);

$stmt->execute([$_SESSION['user_id']]);

$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>

<h3>My Records</h3>

<?php foreach ($records as $record): ?>

    <p>
        <?php echo htmlspecialchars($record['title']); ?>

        <a href="record.php?id=<?php echo (int)$record['id']; ?>">
            View Record
        </a>
    </p>

<?php endforeach; ?>

<a href="logout.php">Logout</a>

</body>
</html>
