<?php
require_once 'config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
$stmt = $id ? $pdo->prepare("SELECT * FROM services WHERE id = :id") : false;
if ($stmt) { $stmt->execute(['id'=>$id]); $record=$stmt->fetch(); } else { $record=false; }
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>View Record</title></head><body>
<h1>Record Details</h1><?php if (!$record): ?><p>Record not found.</p><?php else: ?>
<p><strong>ID:</strong> <?= (int)$record['id'] ?></p><p><strong>Service Name:</strong> <?= htmlspecialchars((string)$record['service_name'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Category:</strong> <?= htmlspecialchars((string)$record['category'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Fee:</strong> <?= htmlspecialchars((string)$record['fee'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Available Slots:</strong> <?= htmlspecialchars((string)$record['available_slots'], ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<p><a href="index.php">Back</a></p></body></html>
