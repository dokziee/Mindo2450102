<?php
require_once 'config.php';
$records = $pdo->query("SELECT id, student_number, student_name, course_name, semester, status FROM enroll_tb ORDER BY id DESC")->fetchAll();
function h($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Enrollment Information System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../projects.css">
</head>

<body>
    <div class="topbar"><a class="brand" href="../../index.php"><span class="brand-mark">A</span><span>mindo<span class="dot">.</span></span></a><a class="btn btn-light" href="../../projects.php">&larr; all projects</a></div>
    <h1>Enrollment Information System</h1>
    <p><a class="btn btn-primary" href="create.php">Add New Record</a></p>
    <?php if (!$records): ?>
        <p>No records found.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student Number</th>
                        <th>Student Name</th>
                        <th>Course Name</th>
                        <th>Semester</th>
                        <th>Enrollment Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $record): ?>
                        <tr>
                            <td><?= h($record['id']) ?></td>
                            <td><?= htmlspecialchars((string)$record['student_number'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$record['student_name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$record['course_name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$record['semester'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$record['status'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><a href="view.php?id=<?= h($record['id']) ?>">View</a>
                                <a href="edit.php?id=<?= h($record['id']) ?>">Edit</a>
                                <a href="delete.php?id=<?= h($record['id']) ?>">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</body>

</html>