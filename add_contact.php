<?php
require 'db.php';

$name = '';
$phone = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone_number'] ?? '');

    $errors = validate_contact($name, $phone);

    if (!$errors) {
        try {
            $stmt = $conn->prepare('INSERT INTO contacts_table (name, phone_number) VALUES (?, ?)');
            $stmt->bind_param('ss', $name, $phone);
            $stmt->execute();
            $stmt->close();
            header('Location: index.php?msg=added');
            exit;
        } catch (mysqli_sql_exception $e) {
            $errors[] = 'Could not save the contact. Please try again.';
        }
    }
}

page_head('Add contact');
?>
<h1>Add contact</h1>

<?php foreach ($errors as $err): ?>
    <div class="alert error"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post" action="add_contact.php">
    <label for="name">Name</label>
    <input type="text" id="name" name="name" maxlength="100" value="<?= e($name) ?>" required>

    <label for="phone_number">Phone number</label>
    <input type="text" id="phone_number" name="phone_number" maxlength="20" value="<?= e($phone) ?>" required>

    <p>
        <button type="submit" class="btn">Add</button>
        <a class="btn gray" href="index.php">Cancel</a>
    </p>
</form>
<?php page_foot();
