<?php require_once 'includes/header.php'; ?>
<?php require_once '../api/config.php'; $db = getDB(); ?>

<h1>Dashboard</h1>

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;">

    <div class="card">
        <h3>Total Products</h3>
        <p><?= $db->query("SELECT COUNT(*) FROM products")->fetchColumn(); ?></p>
    </div>

    <div class="card">
        <h3>Total Orders</h3>
        <p><?= $db->query("SELECT COUNT(*) FROM orders")->fetchColumn(); ?></p>
    </div>

    <div class="card">
        <h3>Total Revenue</h3>
        <p>₹<?= $db->query("SELECT SUM(total) FROM orders")->fetchColumn(); ?></p>
    </div>

</div>

<?php require_once 'includes/footer.php'; ?>