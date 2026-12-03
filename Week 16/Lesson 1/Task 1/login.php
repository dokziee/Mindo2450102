
<?php
require "db.php";
require "auth.php";

$message = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    $dummyHash = password_hash("dummy-password", PASSWORD_DEFAULT);

    $hash = $user ? $user['password'] : $dummyHash;

    $passwordCorrect = password_verify($password, $hash);

    if (
        $user &&
        (!$user['locked_until'] || strtotime($user['locked_until']) <= time()) &&
        $passwordCorrect
    ) {

        session_regenerate_id(true);

        $stmt = $conn->prepare(
            "UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE id = ?"
        );
        $stmt->execute([$user['id']]);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        header("Location: dashboard.php");
        exit;

    } else {

        if ($user && (!$user['locked_until'] || strtotime($user['locked_until']) <= time())) {

            $stmt = $conn->prepare(
                "UPDATE users SET failed_attempts = failed_attempts + 1 WHERE id = ?"
            );
            $stmt->execute([$user['id']]);

            $stmt = $conn->prepare(
                "UPDATE users
                 SET locked_until = DATE_ADD(NOW(), INTERVAL 30 SECOND)
                 WHERE id = ? AND failed_attempts >= 3"
            );
            $stmt->execute([$user['id']]);
        }

        $message = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required><br><br>

    <input type="password" name="password" placeholder="Password" required><br><br>

    <button type="submit" name="login">Login</button>
</form>

<p><?php echo htmlspecialchars($message); ?></p>

<a href="register.php">Create Account</a>

</body>
</html>
