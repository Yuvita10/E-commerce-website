<?php require_once 'includes/header.php'; ?>
<?php require_once '../api/config.php'; 
$db = getDB(); 
?>

<div class="main">

    <div class="card" style="display:flex; justify-content:space-between; align-items:center;">
        <h2>Products</h2>
        <a href="add-product.php" class="btn btn-primary">+ Add Product</a>
    </div>

    <?php
    // DELETE PRODUCT (safe handling)
    if (isset($_GET['delete'])) {
        $stmt = $db->prepare("DELETE FROM products WHERE id=?");
        $stmt->execute([$_GET['delete']]);
        echo "<script>window.location.href='products.php';</script>";
        exit;
    }
    ?>

    <div class="card">

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

            <?php
            $products = $db->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();

            foreach ($products as $p):
            ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td>₹<?= $p['price'] ?></td>
                   <td>

    <div class="action-buttons">
        <a href="edit-product.php?id=<?= $p['id'] ?>" class="btn btn-edit">
            Edit
        </a>

        <a href="products.php?delete=<?= $p['id'] ?>" 
           class="btn btn-delete"
           onclick="return confirm('Delete this product?')">
            Delete
        </a>
    </div>

</td>
                </tr>
            <?php endforeach; ?>

            </tbody>
        </table>

    </div>
</div>

<?php require_once 'includes/footer.php'; ?>