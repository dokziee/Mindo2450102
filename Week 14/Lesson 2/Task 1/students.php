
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

function getStudents($conn, $page, $perPage)
{
    $page = filter_var($page, FILTER_VALIDATE_INT);
    $perPage = filter_var($perPage, FILTER_VALIDATE_INT);

    if ($page === false || $page < 1) {
        $page = 1;
    }

    if ($perPage === false || $perPage < 1) {
        $perPage = 10;
    }

    $perPage = min($perPage, 100);

    $offset = ($page - 1) * $perPage;

    $sql = "SELECT id, name, email
            FROM students1
            ORDER BY id ASC
            LIMIT :limit OFFSET :offset";

    $stmt = $conn->prepare($sql);

    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll();
}

try {

    $page = $_GET['page'] ?? 1;
    $perPage = $_GET['per_page'] ?? 10;

    $students = getStudents($conn, $page, $perPage);

    ?>

    <!DOCTYPE html>
    <html>
    <head>
        <title>Student List</title>
    </head>
    <body>

        <h2>Student List</h2>

        <table border="1" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
            </tr>

            <?php foreach ($students as $student): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars((string)$student['id'], ENT_QUOTES, 'UTF-8') ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($student['name'], ENT_QUOTES, 'UTF-8') ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($student['email'], ENT_QUOTES, 'UTF-8') ?>
                    </td>
                </tr>
            <?php endforeach; ?>

        </table>

        <p>
            <a href="?page=1&per_page=10">Page 1</a> |
            <a href="?page=2&per_page=10">Page 2</a> |
            <a href="?page=3&per_page=10">Page 3</a>
        </p>

    </body>
    </html>

    <?php

} catch (PDOException $e) {
    echo "Database error.";
}

?>
