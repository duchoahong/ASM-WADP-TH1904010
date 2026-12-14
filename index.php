<?php
require 'db.php';

$messages = [
    'added'   => 'Contact added.',
    'updated' => 'Contact updated.',
    'deleted' => 'Contact deleted.',
];
$msg = isset($_GET['msg'], $messages[$_GET['msg']]) ? $messages[$_GET['msg']] : '';
$error = isset($_GET['error']) ? 'Something went wrong. Please try again.' : '';

$contacts = [];
try {
    $result = $conn->query('SELECT id, name, phone_number FROM contacts_table ORDER BY id DESC');
    $contacts = $result->fetch_all(MYSQLI_ASSOC);
    $result->free();
} catch (mysqli_sql_exception $e) {
    $error = 'Could not load contacts. Please try again later.';
}

page_head('Contacts');
?>
<h1>Phone Book</h1>
<a class="btn" href="add_contact.php">Add new contact</a>

<?php if ($msg): ?>
    <div class="alert ok"><?= e($msg) ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert error"><?= e($error) ?></div>
<?php endif; ?>

<table>
    <thead>
        <tr><th>ID</th><th>Name</th><th>Phone number</th><th>Action</th></tr>
    </thead>
    <tbody>
    <?php if (count($contacts) === 0): ?>
        <tr><td colspan="4">No contacts found.</td></tr>
    <?php else: ?>
        <?php foreach ($contacts as $c): ?>
        <tr>
            <td><?= e($c['id']) ?></td>
            <td><?= e($c['name']) ?></td>
            <td><?= e($c['phone_number']) ?></td>
            <td class="actions">
                <a class="btn small gray" href="edit_contact.php?id=<?= (int)$c['id'] ?>">Edit</a>
                <form class="inline" method="post" action="delete_contact.php"
                      onsubmit="return confirm('Delete this contact?');">
                    <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                    <button type="submit" class="btn small red">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>
<?php page_foot();
