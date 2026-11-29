<?php
require_once 'config.php';
$values = [
    'guest_name' => '',
    'room_number' => '',
    'check_in' => '',
    'check_out' => '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $unused) {
        $values[$key] = trim($_POST[$key] ?? '');
    }
    if ($values['guest_name'] === '') $errors[] = 'Guest Name is required.';
    if ($values['room_number'] === '') $errors[] = 'Room Number is required.';
    if ($values['check_in'] === '') $errors[] = 'Check-in Date is required.';
    if ($values['check_out'] === '') $errors[] = 'Check-out Date is required.';
    $validDate = function ($date) {
        $parsed = DateTime::createFromFormat('!Y-m-d', $date);
        return $parsed && $parsed->format('Y-m-d') === $date;
    };
    if (!$validDate($values['check_in']) || !$validDate($values['check_out'])) {
        $errors[] = 'Enter valid dates in YYYY-MM-DD format.';
    } elseif ($values['check_out'] <= $values['check_in']) {
        $errors[] = 'Check-out date must be later than check-in date.';
    }
    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO bookings (guest_name, room_number, check_in, check_out) VALUES (:guest_name, :room_number, :check_in, :check_out)");
        $stmt->execute(['guest_name' => $values['guest_name'], 'room_number' => $values['room_number'], 'check_in' => $values['check_in'], 'check_out' => $values['check_out']]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Add Hotel Booking Information System Record</title></head><body>
<h1>Add New Record</h1>
<?php if ($errors): ?><ul><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul><?php endif; ?>
<form method="post">
<label for="guest_name">Guest Name:</label>
<input type="text" id="guest_name" name="guest_name" value="<?= htmlspecialchars((string)$values['guest_name'], ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required><br><br>
<label for="room_number">Room Number:</label>
<input type="text" id="room_number" name="room_number" value="<?= htmlspecialchars((string)$values['room_number'], ENT_QUOTES, 'UTF-8') ?>" maxlength="20" required><br><br>
<label for="check_in">Check-in Date:</label>
<input type="date" id="check_in" name="check_in" value="<?= htmlspecialchars((string)$values['check_in'], ENT_QUOTES, 'UTF-8') ?>"  required><br><br>
<label for="check_out">Check-out Date:</label>
<input type="date" id="check_out" name="check_out" value="<?= htmlspecialchars((string)$values['check_out'], ENT_QUOTES, 'UTF-8') ?>"  required><br><br>
<button type="submit">Save Record</button>
</form>
<p><a href="index.php">Back / Cancel</a></p>
</body></html>
