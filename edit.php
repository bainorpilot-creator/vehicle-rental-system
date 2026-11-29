<?php
require_once 'config.php';

function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function isValidDate($date) {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d !== false && $d->format('Y-m-d') === $date;
}

$errors = [];
$values = [
    'customer_name' => '',
    'vehicle_plate' => '',
    'rental_start' => '',
    'return_date' => ''
];

$rawId = ($_SERVER['REQUEST_METHOD'] === 'POST') ? ($_POST['id'] ?? '') : ($_GET['id'] ?? '');
$id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = false;

if ($id !== false) {
    $stmt = $pdo->prepare('SELECT id, customer_name, vehicle_plate, rental_start, return_date FROM rentals WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}

if (!$record) {
    http_response_code(404);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $field => $unused) {
        $values[$field] = (isset($_POST[$field]) && is_string($_POST[$field])) ? trim($_POST[$field]) : '';
    }

    if ($values['customer_name'] === '') {
        $errors[] = 'Customer Name is required.';
    } elseif (mb_strlen($values['customer_name']) > 100) {
        $errors[] = 'Customer Name must not exceed 100 characters.';
    }
    if ($values['vehicle_plate'] === '') {
        $errors[] = 'Vehicle Plate Number is required.';
    } elseif (mb_strlen($values['vehicle_plate']) > 20) {
        $errors[] = 'Vehicle Plate Number must not exceed 20 characters.';
    }
    if ($values['rental_start'] === '') {
        $errors[] = 'Rental Start Date is required.';
    } elseif (!isValidDate($values['rental_start'])) {
        $errors[] = 'Rental start must be a valid date in YYYY-MM-DD format.';
    }
    if ($values['return_date'] === '') {
        $errors[] = 'Return Date is required.';
    } elseif (!isValidDate($values['return_date'])) {
        $errors[] = 'Return date must be a valid date in YYYY-MM-DD format.';
    }
    if (isValidDate($values['rental_start']) && isValidDate($values['return_date'])
        && $values['return_date'] <= $values['rental_start']) {
        $errors[] = 'Return date must be later than the rental start date.';
    }

    if (count($errors) === 0) {
        $stmt = $pdo->prepare(
            'UPDATE rentals SET customer_name = :customer_name, vehicle_plate = :vehicle_plate, rental_start = :rental_start, return_date = :return_date WHERE id = :id'
        );
        $stmt->execute([
        ':customer_name' => $values['customer_name'],
        ':vehicle_plate' => $values['vehicle_plate'],
        ':rental_start' => $values['rental_start'],
        ':return_date' => $values['return_date'],
        ':id' => $id
        ]);
        header('Location: index.php');
        exit;
    }
} else {
    foreach ($values as $field => $unused) {
        $values[$field] = (string)$record[$field];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Rental</title>
<link rel="stylesheet" href="../system.css">
</head>
<body class="case-vehicle">
<?php if (!$record): ?>
<h1>Record not found</h1>
<p>Record not found.</p>
<p><a href="index.php">Back</a></p>
</body>
</html>
<?php else: ?>
<h1>Edit Rental #<?php echo (int)$record['id']; ?></h1>

<?php if (count($errors) > 0): ?>
<div class="errors">
  <ul>
    <?php foreach ($errors as $error): ?>
    <li><?php echo h($error); ?></li>
    <?php endforeach; ?>
  </ul>
</div>
<?php endif; ?>

<?php  ?>
<form method="post" action="edit.php?id=<?php echo (int)$record['id']; ?>" novalidate>
    <input type="hidden" name="id" value="<?php echo (int)$record['id']; ?>">
    <label for="customer_name">Customer Name</label>
    <input type="text" id="customer_name" name="customer_name" maxlength="100" value="<?php echo h($values['customer_name']); ?>" required>
    <label for="vehicle_plate">Vehicle Plate Number</label>
    <input type="text" id="vehicle_plate" name="vehicle_plate" maxlength="20" value="<?php echo h($values['vehicle_plate']); ?>" required>
    <label for="rental_start">Rental Start Date</label>
    <input type="date" id="rental_start" name="rental_start" value="<?php echo h($values['rental_start']); ?>" required>
    <label for="return_date">Return Date</label>
    <input type="date" id="return_date" name="return_date" value="<?php echo h($values['return_date']); ?>" required>

    <button type="submit">Update</button>
    <a href="index.php">Cancel</a>
</form>
</body>
</html>
<?php endif; ?>