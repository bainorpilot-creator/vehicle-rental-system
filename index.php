<?php
require_once 'config.php';

function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }

$records = $pdo->query('SELECT id, customer_name, vehicle_plate, rental_start, return_date FROM rentals ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Vehicle Rental Information System</title>
<link rel="stylesheet" href="../system.css">
</head>
<body class="case-vehicle">
<p class="back"><a href="../index.html">&larr; Back to portfolio</a></p>
<h1>Vehicle Rental Information System</h1>
<p class="actions"><a href="create.php">Add New</a></p>

<?php if (count($records) === 0): ?>
  <p>No records found.</p>
<?php else: ?>
<table>
  <tr><th>ID</th><th>Customer Name</th><th>Vehicle Plate Number</th><th>Rental Start Date</th><th>Return Date</th><th>Actions</th></tr>
  <?php foreach ($records as $record): ?>
  <tr>
      <td><?php echo h($record['id']); ?></td>
      <td><?php echo h($record['customer_name']); ?></td>
      <td><?php echo h($record['vehicle_plate']); ?></td>
      <td><?php echo h($record['rental_start']); ?></td>
      <td><?php echo h($record['return_date']); ?></td>
      <td>
        <a href="view.php?id=<?php echo (int)$record['id']; ?>">View</a> |
        <a href="edit.php?id=<?php echo (int)$record['id']; ?>">Edit</a> |
        <a href="delete.php?id=<?php echo (int)$record['id']; ?>">Delete</a>
      </td>
  </tr>
  <?php endforeach; ?>
</table>
<?php endif; ?>
</body>
</html>