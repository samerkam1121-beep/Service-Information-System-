<?php
require_once 'config.php';
$errors = [];
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
if ($_SERVER['REQUEST_METHOD'] === 'POST') $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
$stmt = $id ? $pdo->prepare("SELECT * FROM services WHERE id = :id") : false;
if ($stmt) { $stmt->execute(['id'=>$id]); $record=$stmt->fetch(); } else { $record=false; }
$values = $record ?: array_fill_keys(['service_name', 'category', 'fee', 'available_slots'], '');
if (!$record) $errors[] = 'Record not found.';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $record) {
    $data = [];
    foreach (['service_name', 'category', 'fee', 'available_slots'] as $field) { $data[$field] = trim($_POST[$field] ?? ''); $values[$field] = $data[$field]; }
    
    foreach (['service_name', 'category', 'fee', 'available_slots'] as $field) {
        if ($data[$field] === '') $errors[] = ucfirst(str_replace('_',' ',$field)) . ' is required.';
    }
    if (!$errors) {
        if (!preg_match('/^(0|[1-9][0-9]*)(\.[0-9]{1,2})?$/', $data['fee'])) $errors[] = 'Fee must be non-negative with at most two decimal places.';
if (!preg_match('/^(0|[1-9][0-9]*)$/', $data['available_slots'])) $errors[] = 'Available slots must be a whole number greater than or equal to zero.';
    }

    if (!$errors) {
        $data['id'] = $id;
        $update = $pdo->prepare("UPDATE services SET service_name = :service_name, category = :category, fee = :fee, available_slots = :available_slots WHERE id = :id");
        $update->execute($data);
        header('Location: index.php'); exit;
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Edit Record</title></head><body>
<h1>Edit Service Information System Record</h1>
<?php foreach ($errors as $error): ?><p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endforeach; ?>
<?php if ($record): ?><form method="post"><input type="hidden" name="id" value="<?= (int)$id ?>">
<p><label>Service Name<br><input type="text" name="service_name" value="<?= htmlspecialchars((string)($values['service_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required></label></p>
<p><label>Category<br><input type="text" name="category" value="<?= htmlspecialchars((string)($values['category'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" maxlength="50" required></label></p>
<p><label>Fee<br><input type="number" name="fee" value="<?= htmlspecialchars((string)($values['fee'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" min="0" step="0.01" required></label></p>
<p><label>Available Slots<br><input type="number" name="available_slots" value="<?= htmlspecialchars((string)($values['available_slots'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" min="0" step="1" required></label></p><button type="submit">Update</button></form><?php endif; ?>
<p><a href="index.php">Back</a></p></body></html>
