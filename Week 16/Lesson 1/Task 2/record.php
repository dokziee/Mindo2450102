
<?php
require "db.php";
require "auth.php";

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(404);
    exit("Record not found.");
}

$stmt = $conn->prepare(
    "SELECT * FROM records WHERE id = ? AND user_id = ?"
);

$stmt->execute([$id, $_SESSION['user_id']]);

$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$record) {
    http_response_code(404);
    exit("Record not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Record</title>
</head>
<body>

<h2><?php echo htmlspecialchars($record['title']); ?></h2>

<p><?php echo htmlspecialchars($record['description']); ?></p>

<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
