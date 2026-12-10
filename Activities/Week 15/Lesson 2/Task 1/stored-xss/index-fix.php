<?php
include "db.php";

function e($value) {
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

if (isset($_POST['submit'])) {
    $comment = $_POST['comment'];

    $stmt = $conn->prepare("INSERT INTO comments (comment) VALUES (?)");
    $stmt->bind_param("s", $comment);
    $stmt->execute();

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Stored XSS Demo</title>
</head>
<body>

    <h2>Comment App</h2>

    <form method="POST">
        <textarea name="comment" required></textarea>
        <button type="submit" name="submit">Post Comment</button>
    </form>

    <h3>Comments</h3>

    <?php
    $result = $conn->query("SELECT * FROM comments ORDER BY id DESC");

    while ($row = $result->fetch_assoc()) {
        echo "<p>" . e($row['comment']) . "</p>";
    }
    ?>

</body>
</html>