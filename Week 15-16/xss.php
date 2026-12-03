<?php
$msg = $_GET["msg"] ?? "";
?>

<!DOCTYPE html>
<html>
<head>
    <title>XSS Demonstration</title>
</head>
<body>

<h2>XSS Demonstration</h2>

<p>Message: <?php echo htmlspecialchars($msg, ENT_QUOTES, 'UTF-8'); ?></p>
</body>
</html>