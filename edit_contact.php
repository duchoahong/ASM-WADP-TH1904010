<?php
require 'db.php';

$id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
$errors = [];
$contact = null;

try {
    $stmt = $conn->prepare('SELECT id, name, phone_number FROM contacts_table WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $contact = $stmt->get_result()->fetch_assoc();
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    $errors[] = 'Could not load the contact. Please try again later.';
}

if ($contact && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone_number'] ?? '');

    $contact['name'] = $name;
    $contact['phone_number'] = $phone;

    $errors = validate_contact($name, $phone);

    if (!$errors) {
        try {
            $stmt = $conn->prepare('UPDATE contacts_table SET name = ?, phone_number = ? WHERE id = ?');
            $stmt->bind_param('ssi', $name, $phone, $id);
            $stmt->execute();
            $stmt->close();
            header('Location: index.php?msg=updated');
            exit;
        } catch (mysqli_sql_exception $e) {
            $errors[] = 'Could not update the contact. Please try again.';
        }
    }
}

page_head('Edit contact');
?>
<h1>Edit contact</h1>

<?php foreach ($errors as $err): ?>
    <div class="alert error"><?= e($err) ?></div>
<?php endforeach; ?>

<?php if (!$contact): ?>
    <?php if (!$errors): ?>
        <div class="alert error">Contact not found.</div>
    <?php endif; ?>
    <a class="btn gray" href="index.php">Back to list</a>
<?php else: ?>
    <form method="post" action="edit_contact.php">
        <input type="hidden" name="id" value="<?= (int)$contact['id'] ?>">

        <label for="name">Name</label>
        <input type="text" id="name" name="name" maxlength="100" value="<?= e($contact['name']) ?>" required>

        <label for="phone_number">Phone number</label>
        <input type="text" id="phone_number" name="phone_number" maxlength="20" value="<?= e($contact['phone_number']) ?>" required>

        <p>
            <button type="submit" class="btn">Save</button>
            <a class="btn gray" href="index.php">Cancel</a>
        </p>
    </form>
<?php endif; ?>
<?php page_foot();
