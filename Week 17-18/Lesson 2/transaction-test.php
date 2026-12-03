<?php
require_once "db.php";

$pdo = getPDO();

$message = "";
$enrolmentId = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $studentId = (int) $_POST["student_id"];
    $subjectId = (int) $_POST["subject_id"];

    try {
        $pdo->beginTransaction();

        // First statement: insert enrolment.
        $stmt = $pdo->prepare(
            "INSERT INTO enrolments (student_id, subject_id)
             VALUES (:student_id, :subject_id)"
        );

        $stmt->execute([
            ":student_id" => $studentId,
            ":subject_id" => $subjectId
        ]);

        $enrolmentId = $pdo->lastInsertId();

        // Second statement: deliberately invalid column.
        $stmt = $pdo->prepare(
            "UPDATE subjects
             SET slot_left = slots_left - 1
             WHERE subject_id = :subject_id"
        );

        $stmt->execute([
            ":subject_id" => $subjectId
        ]);

        $pdo->commit();

    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $message = "Transaction rolled back: " . $e->getMessage();
    }

    if ($enrolmentId !== null) {
        $check = $pdo->prepare(
            "SELECT * FROM enrolments WHERE enrolment_id = :id"
        );

        $check->execute([":id" => $enrolmentId]);

        $result = $check->fetch();

        echo "<h3>Rollback verification:</h3>";
        var_dump($result);
    }
}
?>

<h2>Transaction Test</h2>

<p><?= htmlspecialchars($message) ?></p>

<form method="POST">
    <label>Student ID:</label>
    <input type="number" name="student_id" required>
    <br><br>

    <label>Subject ID:</label>
    <input type="number" name="subject_id" required>
    <br><br>

    <button type="submit">Test Transaction</button>
</form>