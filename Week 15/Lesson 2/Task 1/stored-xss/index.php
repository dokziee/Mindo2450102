<?php
include "db.php";

if (isset($_POST['submit'])) {
    $comment = $_POST['comment'];

    $stmt = $conn->prepare("INSERT INTO comments (comment) VALUES (?)");
    $stmt->bind_param("s", $comment);
    $stmt->execute();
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
    echo "<p>" . $row['comment'] . "</p>";
}
?>

</body>
</html>