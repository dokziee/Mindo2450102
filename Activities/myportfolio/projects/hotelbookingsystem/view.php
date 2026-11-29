<?php
require_once 'config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = null;
if ($id) {
    $stmt = $pdo->prepare("SELECT id, guest_name, room_number, check_in, check_out FROM bookings WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $record = $stmt->fetch();
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>View Record</title></head><body>
<?php if (!$record): ?><h1>Record not found</h1><p><a href="index.php">Back</a></p>
<?php else: ?>
<h1>Record Details</h1><p><strong>ID:</strong> <?= htmlspecialchars((string)$record['id'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Guest Name:</strong> <?= htmlspecialchars((string)$record['guest_name'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Room Number:</strong> <?= htmlspecialchars((string)$record['room_number'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Check-in Date:</strong> <?= htmlspecialchars((string)$record['check_in'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Check-out Date:</strong> <?= htmlspecialchars((string)$record['check_out'], ENT_QUOTES, 'UTF-8') ?></p>
<p><a href="index.php">Back</a></p>
<?php endif; ?>
</body></html>
