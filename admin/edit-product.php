<?php require_once 'includes/header.php'; ?>
<?php require_once '/../api/config.php'; $db = getDB(); ?>

<?php
$id = $_GET['id'];
$product = $db->prepare("SELECT * FROM products WHERE id=?");
$product->execute([$id]);
$p = $product->fetch();
?>

<form method="POST">
    Name: <input name="name" value="<?= $p['name'] ?>"><br><br>
    Price: <input name="price" value="<?= $p['price'] ?>"><br><br>
    <button>Update</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db->prepare("UPDATE products SET name=?, price=? WHERE id=?")
       ->execute([$_POST['name'], $_POST['price'], $id]);
    echo "Updated!";
}
?>

<?php require_once 'includes/footer.php'; ?>