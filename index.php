<?php
require_once 'config.php';
$records = $pdo->query("SELECT * FROM services ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Service Information System</title></head><body>
<h1>Service Information System</h1><p><a href="create.php">Add New</a></p>
<?php if (!$records): ?><p>No records found.</p><?php else: ?>
<table border="1" cellpadding="8"><thead><tr><th>ID</th><th>Service Name</th><th>Category</th><th>Fee</th><th>Available Slots</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($records as $record): ?><tr><td><?= (int)$record['id'] ?></td><td><?= htmlspecialchars((string)$record['service_name'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars((string)$record['category'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars((string)$record['fee'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars((string)$record['available_slots'], ENT_QUOTES, 'UTF-8') ?></td>
<td><a href="view.php?id=<?= (int)$record['id'] ?>">View</a> |
<a href="edit.php?id=<?= (int)$record['id'] ?>">Edit</a> |
<a href="delete.php?id=<?= (int)$record['id'] ?>">Delete</a></td></tr><?php endforeach; ?>
</tbody></table><?php endif; ?></body></html>
