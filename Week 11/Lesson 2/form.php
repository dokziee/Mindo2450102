<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST) && empty($_FILES)) {
    die("Error: Request exceeds post_max_size (" . ini_get('post_max_size') . ").");
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['name'])) {
        $message = "Name is required.";
    } else {
        $message = "Form submitted successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form</title>
</head>
<body>

<h2>Student Form</h2>

<form method="POST">
    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Message:</label><br>
    <textarea name="message"></textarea><br><br>

    <button type="submit">Submit</button>
</form>

<p><?php echo htmlspecialchars($message); ?></p>

</body>
</html>
