<?php
require_once "db.php";
session_start();

function findUserByEmail($email) {
    $pdo = getPDO();

    $stmt = $pdo->prepare(
        "SELECT * FROM users WHERE email = :email LIMIT 1"
    );

    $stmt->execute([":email" => $email]);

    return $stmt->fetch();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $user = findUserByEmail($email);

    // Temporary evidence for Task 2.
    var_dump($user);

    if ($user && password_verify($password, $user["password_hash"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["name"] = $user["name"];

        header("Location: students.php");
        exit;
    }

    $error = "Invalid email or password.";
}
?>

<h2>Login</h2>

<p><?= htmlspecialchars($error) ?></p>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
</form>