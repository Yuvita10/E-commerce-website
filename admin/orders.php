<?php require_once 'includes/header.php'; ?>
<?php require_once '../api/config.php'; $db = getDB(); ?>

<h1>Orders</h1>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th><th>Name</th><th>Total</th>
</tr>

<?php
$orders = $db->query("SELECT * FROM orders ORDER BY id DESC")->fetchAll();
foreach ($orders as $o):
?>
<tr>
    <td><?= $o['id'] ?></td>
    <td><?= $o['full_name'] ?></td>
    <td>₹<?= $o['total'] ?></td>
</tr>
<?php endforeach; ?>
</table>

<?php require_once 'includes/footer.php'; ?>