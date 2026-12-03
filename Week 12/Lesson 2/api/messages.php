
<?php
require_once "guard.php";

header("Content-Type: application/json");

$since = isset($_GET["since"]) ? (int) $_GET["since"] : 0;

$stmt = $conn->prepare(
    "SELECT id, message FROM messages
     WHERE id > ?
     ORDER BY id ASC"
);

$stmt->execute([$since]);

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$newestStmt = $conn->query(
    "SELECT COALESCE(MAX(id), 0) FROM messages"
);

$newestId = (int) $newestStmt->fetchColumn();

echo json_encode([
    "data" => $data,
    "newest_id" => $newestId
]);
?>
