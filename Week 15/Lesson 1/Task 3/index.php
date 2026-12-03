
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

$uploadFolder = "C:\\xampp\\private_uploads";
$maxSize = 2 * 1024 * 1024;

if (!is_dir($uploadFolder)) {
    mkdir($uploadFolder, 0755, true);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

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
        $errors[] = "Invalid email address.";
    }

    // Validate category
    if (!in_array($category, $categories, true)) {
        $errors[] = "Invalid category selected.";
    }

    // Validate message
    if ($body === "") {
        $errors[] = "Message is required.";
    } elseif (strlen($body) > 1000) {
        $errors[] = "Message must not exceed 1000 characters.";
    }

    // Validate uploaded file
    $fileName = null;

    if (!isset($_FILES["myfile"])) {
        $errors[] = "Please select a file.";
    } elseif ($_FILES["myfile"]["error"] === UPLOAD_ERR_NO_FILE) {
        $errors[] = "Please select a file.";
    } elseif ($_FILES["myfile"]["error"] !== UPLOAD_ERR_OK) {
        $errors[] = "File upload failed.";
    } else {

        $file = $_FILES["myfile"];

        if ($file["size"] > $maxSize) {
            $errors[] = "File must not exceed 2 MB.";
        }

        if (!is_uploaded_file($file["tmp_name"])) {
            $errors[] = "Invalid uploaded file.";
        } else {

            // Check real MIME type, not the browser-provided type
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($file["tmp_name"]);

            $allowedTypes = [
                "image/jpeg" => "jpg",
                "image/png"  => "png",
                "image/gif"  => "gif",
                "image/webp" => "webp"
            ];

            if (!array_key_exists($mimeType, $allowedTypes)) {
                $errors[] = "Only JPG, PNG, GIF, and WEBP files are allowed.";
            }
        }
    }

    // Save only when validation passes
    if (empty($errors)) {

        // Generate our own filename
        $fileName = bin2hex(random_bytes(16))
                  . "." . $allowedTypes[$mimeType];

        $destination = $uploadFolder . DIRECTORY_SEPARATOR . $fileName;

        if (!move_uploaded_file($file["tmp_name"], $destination)) {
            $errors[] = "Unable to save uploaded file.";
        } else {

            try {

                $sql = "INSERT INTO student_messages
                        (name, email, category, body, file_name)
                        VALUES
                        (:name, :email, :category, :body, :file_name)";

                $stmt = $conn->prepare($sql);

                $stmt->execute([
                    ":name" => $name,
                    ":email" => $email,
                    ":category" => $category,
                    ":body" => $body,
                    ":file_name" => $fileName
                ]);

                $success = "Form and file submitted successfully.";

                $name = "";
                $email = "";
                $category = "";
                $body = "";

            } catch (PDOException $e) {

                // Remove uploaded file if database insertion fails
                if (file_exists($destination)) {
                    unlink($destination);
                }

                $errors[] = "Database error. Submission was not saved.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure File Upload Form</title>
</head>
<body>

    <h2>Secure File Upload Form</h2>

    <?php if (!empty($errors)): ?>
        <div style="color: red;">
            <h3>Please fix these errors:</h3>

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

    <form method="POST" enctype="multipart/form-data">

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
        <textarea name="body" rows="5" cols="40"><?= htmlspecialchars($body, ENT_QUOTES, 'UTF-8') ?></textarea>
        <br><br>

        <label>Upload Image:</label><br>
        <input
            type="file"
            name="myfile"
            accept=".jpg,.jpeg,.png,.gif,.webp"
        >
        <br><br>

        <button type="submit">Submit</button>

    </form>

</body>
</html>
