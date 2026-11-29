<?php
require_once 'config.php';

function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }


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
    
    $stmt = $pdo->prepare('DELETE FROM rentals WHERE id = :id');
    $stmt->execute([':id' => $id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Delete Rental</title>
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
<h1>Delete Rental</h1>
<p>Are you sure you want to delete this record? This cannot be undone.</p>
<table>
  <tr><th>ID</th><td><?php echo h($record['id']); ?></td></tr>
  <tr><th>Customer Name</th><td><?php echo h($record['customer_name']); ?></td></tr>
  <tr><th>Vehicle Plate Number</th><td><?php echo h($record['vehicle_plate']); ?></td></tr>
  <tr><th>Rental Start Date</th><td><?php echo h($record['rental_start']); ?></td></tr>
  <tr><th>Return Date</th><td><?php echo h($record['return_date']); ?></td></tr>
</table>

<form method="post" action="delete.php?id=<?php echo (int)$record['id']; ?>">
    <input type="hidden" name="id" value="<?php echo (int)$record['id']; ?>">
    <button type="submit">Confirm Delete</button>
    <a href="index.php">Cancel</a>
</form>
</body>
</html>
<?php endif; ?>