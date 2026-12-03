
<?php
require_once "guard.php";

header("Content-Type: application/json");

$page = isset($_GET["page"]) ? max(1, (int)$_GET["page"]) : 1;
$perPage = isset($_GET["per_page"]) ? (int)$_GET["per_page"] : 10;

$perPage = max(1, min(100, $perPage));

$offset = ($page - 1) * $perPage;

// Get total number of students
$countStmt = $conn->query("SELECT COUNT(*) FROM students1");
$total = (int) $countStmt->fetchColumn();

// Get students for current page
$stmt = $conn->prepare(
    "SELECT * FROM students1 ORDER BY id ASC LIMIT :limit OFFSET :offset"
);

$stmt->bindValue(":limit", $perPage, PDO::PARAM_INT);
$stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
$stmt->execute();

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalPages = (int) ceil($total / $perPage);

echo json_encode([
    "data" => $students,
    "page" => $page,
    "per_page" => $perPage,
    "total" => $total,
    "total_pages" => $totalPages
]);
?>
