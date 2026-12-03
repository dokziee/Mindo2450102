
<?php
require "auth.php";

$_SESSION = [];

setcookie(session_name(), '', [
    'expires' => time() - 42000,
    'path' => '/',
    'secure' => false,
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_destroy();

header("Location: login.php");
exit;
?>
