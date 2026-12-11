<?php
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
    if ($id) {
        $check = $pdo->prepare("SELECT id FROM services WHERE id = :id");
        $check->execute(['id'=>$id]);
        if ($check->fetch()) {
            $delete = $pdo->prepare("DELETE FROM services WHERE id = :id");
            $delete->execute(['id'=>$id]);
        }
    }
    header('Location: index.php'); exit;
}
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
$stmt = $id ? $pdo->prepare("SELECT * FROM services WHERE id = :id") : false;
if ($stmt) { $stmt->execute(['id'=>$id]); $record=$stmt->fetch(); } else { $record=false; }
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Delete Record</title></head><body>
<h1>Confirm Deletion</h1><?php if (!$record): ?><p>Record not found.</p><?php else: ?>
<p>Are you sure you want to delete this record?</p><p><strong>ID:</strong> <?= (int)$record['id'] ?></p>
<p><strong>Service Name:</strong> <?= htmlspecialchars((string)$record['service_name'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Category:</strong> <?= htmlspecialchars((string)$record['category'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Fee:</strong> <?= htmlspecialchars((string)$record['fee'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Available Slots:</strong> <?= htmlspecialchars((string)$record['available_slots'], ENT_QUOTES, 'UTF-8') ?></p>

<form method="post"><input type="hidden" name="id" value="<?= (int)$record['id'] ?>"><button type="submit">Confirm Delete</button></form>
<?php endif; ?><p><a href="index.php">Cancel</a></p></body></html>
