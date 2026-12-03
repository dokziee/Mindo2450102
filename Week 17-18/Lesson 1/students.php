<?php
require "db.php";

$search = $_GET['search'] ?? '';

$stmt = $pdo->prepare(
    "SELECT * FROM students
     WHERE student_name LIKE ?
     ORDER BY student_name ASC"
);

$stmt->execute(["%" . $search . "%"]);
$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>STUDENTS</title>
</head>
<body>

<<<<<<< HEAD
<h2>My Student Database</h2>
=======
<h2>Student Management System</h2>
>>>>>>> feature-x
<a href="add-student.php">Add Student</a>

<form method="GET">
    <input type="text" name="search"
           placeholder="Search student"
           value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Search</button>
</form>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Action</th>
</tr>

<?php if ($students): ?>
    <?php foreach ($students as $student): ?>
    <tr>
        <td><?= htmlspecialchars($student['student_id']) ?></td>
        <td><?= htmlspecialchars($student['student_name']) ?></td>
        <td><?= htmlspecialchars($student['email']) ?></td>
        <td>
            <a href="student.php?id=<?= $student['student_id'] ?>">View</a>
            <a href="edit-student.php?id=<?= $student['student_id'] ?>">Edit</a>
        </td>
    </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="4">No students found.</td>
    </tr>
<?php endif; ?>

</table>

</body>
</html>