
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

$categories = [
    "General",
    "Suggestion",
    "Complaint",
    "Support"
];

$errors = [];
$success = "";

$name = "";
$email = "";
$category = "";
$body = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get and preserve submitted values
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $body = trim($_POST["body"] ?? "");

    // Validate name
    if ($name === "") {
        $errors[] = "Name is required.";
    } elseif (strlen($name) > 100) {
        $errors[] = "Name must not exceed 100 characters.";
    }

    // Validate email
    if ($email === "") {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }

    // Validate category using allow-list
    if ($category === "") {
        $errors[] = "Please select a category.";
    } elseif (!in_array($category, $categories, true)) {
        $errors[] = "Invalid category selected.";
    }

    // Validate message body
    if ($body === "") {
        $errors[] = "Message is required.";
    } elseif (strlen($body) > 1000) {
        $errors[] = "Message must not exceed 1000 characters.";
    }

    // Insert only when there are no validation errors
    if (empty($errors)) {

        $sql = "INSERT INTO student_messages
                (name, email, category, body)
                VALUES (:name, :email, :category, :body)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":name" => $name,
            ":email" => $email,
            ":category" => $category,
            ":body" => $body
        ]);

        $success = "Message submitted successfully.";

        // Clear form after successful submission
        $name = "";
        $email = "";
        $category = "";
        $body = "";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validated Form</title>
</head>
<body>

    <h2>Student Message Form</h2>

    <?php if (!empty($errors)): ?>
        <div style="color: red;">
            <h3>Please fix the following errors:</h3>

            <ul>
                <?php foreach ($errors as $error): ?>
                    <li>
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($success !== ""): ?>
        <p style="color: green;">
            <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Name:</label><br>
        <input
            type="text"
            name="name"
            maxlength="100"
            value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
        >
        <br><br>

        <label>Email:</label><br>
        <input
            type="text"
            name="email"
            value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
        >
        <br><br>

        <label>Category:</label><br>
        <select name="category">
            <option value="">-- Select Category --</option>

            <?php foreach ($categories as $item): ?>
                <option
                    value="<?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?>"
                    <?= $category === $item ? "selected" : "" ?>
                >
                    <?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>

        </select>
        <br><br>

        <label>Message:</label><br>
        <textarea
            name="body"
            rows="5"
            cols="40"
        ><?= htmlspecialchars($body, ENT_QUOTES, 'UTF-8') ?></textarea>
        <br><br>

        <button type="submit">Submit</button>

    </form>

</body>
</html>
