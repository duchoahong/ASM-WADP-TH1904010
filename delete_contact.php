<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    header('Location: index.php?error=1');
    exit;
}

try {
    $stmt = $conn->prepare('DELETE FROM contacts_table WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    header('Location: index.php?msg=deleted');
} catch (mysqli_sql_exception $e) {
    header('Location: index.php?error=1');
}
exit;
