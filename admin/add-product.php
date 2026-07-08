<?php require_once 'includes/header.php'; ?>
<?php require_once '../api/config.php'; 
$db = getDB(); 
?>

<div class="main">
    <div class="card">
        <h2>Add New Product</h2>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Basic validation
            if (
                !empty($_POST['name']) &&
                !empty($_POST['slug']) &&
                !empty($_POST['price']) &&
                !empty($_POST['category_id']) &&
                !empty($_POST['image'])
            ) {
                $stmt = $db->prepare("
                    INSERT INTO products (name, slug, price, category_id, image)
                    VALUES (?,?,?,?,?)
                ");

                $stmt->execute([
                    $_POST['name'],
                    $_POST['slug'],
                    $_POST['price'],
                    $_POST['category_id'],
                    $_POST['image']
                ]);

                echo "<p style='color:green;font-weight:600;'>✔ Product Added Successfully!</p>";
            } else {
                echo "<p style='color:red;font-weight:600;'>⚠ Please fill all fields!</p>";
            }
        }
        ?>

        <form method="POST">

            <label>Product Name</label>
            <input type="text" name="name" placeholder="Enter product name">

            <label>Slug</label>
            <input type="text" name="slug" placeholder="product-slug">

            <label>Price (₹)</label>
            <input type="number" name="price" placeholder="Enter price">

            <label>Category ID</label>
            <input type="number" name="category_id" placeholder="Category ID">

            <label>Image URL</label>
            <input type="text" name="image" placeholder="https://image-link.com">

            <button type="submit" class="btn btn-primary" style="width:100%; margin-top:10px;">
                ➕ Add Product
            </button>

        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>