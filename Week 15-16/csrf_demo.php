<?php
require_once "db.php";

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        http_response_code(403);
        exit("403 Forbidden - Invalid CSRF Token");
    }

    $message = "Form submitted successfully! CSRF token is valid.";

    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CSRF Protection</title>
</head>
<body>

<h2>CSRF Token Demonstration</h2>

<form method="POST">

    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

    <input type="text" name="message"
           placeholder="Enter a message" required>

    <br><br>

    <button type="submit">Submit</button>

</form>

<p><?= htmlspecialchars($message) ?></p>

</body>
</html>