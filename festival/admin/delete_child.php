<?php
// admin/delete_child.php
require '../includes/db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM children WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: dashboard.php?deleted=1");
exit;
