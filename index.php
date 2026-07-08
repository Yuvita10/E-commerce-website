<?php
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';

$db = getDB();

/* ================= FEATURED PRODUCTS ================= */
$featured = $db->query("
    SELECT p.*, c.name as cat_name 
    FROM products p 
    JOIN categories c ON c.id = p.category_id 
    WHERE p.featured = 1 
    ORDER BY p.created_at DESC 
    LIMIT 8
")->fetchAll();

/* ================= CATEGORIES ================= */
$categories = $db->query("SELECT * FROM categories LIMIT 6")->fetchAll();

/* ================= NEW ARRIVALS ================= */
$newArrivals = $db->query("
    SELECT p.*, c.name as cat_name 
    FROM products p 
    JOIN categories c ON c.id = p.category_id 
    ORDER BY p.created_at DESC 
    LIMIT 4
")->fetchAll();
?>

<!-- ================= HERO ================= -->
<section class="hero">
    <div class="hero-bg"></div>

    <div class="container">
        <div class="hero-content">

            <span class="hero-eyebrow">New Season Collection</span>

            <h1>Dress For The<br>Woman <em>You Are</em></h1>

            <p>Discover timeless elegance and modern fashion.</p>

            <div class="hero-btns">

                <!-- FIXED LINK -->
                <a href="<?= BASE_URL ?>shop.php" class="btn btn-primary">
                    Shop Now
                </a>

                <!-- NEW ARRIVALS FILTER -->
               <a href="<?= BASE_URL ?>shop.php?sort=newest" class="btn btn-outline">
                New Arrivals
                </a>

            </div>

        </div>
    </div>
</section>

<!-- ================= CATEGORIES ================= -->
<section class="categories-section">
    <div class="container">

        <div class="section-header">
            <h2>Shop By Category</h2>
        </div>

        <div class="categories-grid">

            <?php foreach ($categories as $cat): ?>

                <a href="<?= BASE_URL ?>shop.php?category=<?= urlencode($cat['slug']) ?>" class="category-card">

                    <img 
                        src="<?= htmlspecialchars($cat['image']) ?>" 
                        onerror="this.src='<?= BASE_URL ?>assets/images/no-image.png'"
                        alt="<?= htmlspecialchars($cat['name']) ?>"
                    >

                    <div class="category-overlay">
                        <h3><?= htmlspecialchars($cat['name']) ?></h3>
                    </div>

                </a>

            <?php endforeach; ?>

        </div>

    </div>
</section>

<!-- ================= FEATURED PRODUCTS ================= -->
<section class="products-section">
    <div class="container">

        <div class="section-header">
            <h2>Featured Products</h2>
        </div>

        <div class="products-grid">

            <?php foreach ($featured as $product): 
                $hasSale = !empty($product['sale_price']);
                $price = $hasSale ? $product['sale_price'] : $product['price'];
            ?>

            <div class="product-card fade-in">

                <!-- IMAGE -->
                <div class="product-img-wrap">

                    <a href="<?= BASE_URL ?>product.php?slug=<?= urlencode($product['slug']) ?>">
                        <img 
                            src="<?= htmlspecialchars($product['image']) ?>"
                            onerror="this.src='<?= BASE_URL ?>assets/images/no-image.png'"
                            alt="<?= htmlspecialchars($product['name']) ?>"
                        >
                    </a>

                    <?php if ($hasSale): ?>
                        <span class="product-badge sale">Sale</span>
                    <?php else: ?>
                        <span class="product-badge">New</span>
                    <?php endif; ?>

                </div>

                <!-- INFO -->
                <div class="product-info">

                    <p class="product-cat">
                        <?= htmlspecialchars($product['cat_name']) ?>
                    </p>

                    <h3 class="product-name">
                        <a href="<?= BASE_URL ?>product.php?slug=<?= urlencode($product['slug']) ?>">
                            <?= htmlspecialchars($product['name']) ?>
                        </a>
                    </h3>

                    <div class="product-price">
                        <?php if ($hasSale): ?>
                            <span class="price-sale">₹<?= number_format($product['sale_price'],2) ?></span>
                            <span class="price-original">₹<?= number_format($product['price'],2) ?></span>
                        <?php else: ?>
                            <span class="price-regular">₹<?= number_format($product['price'],2) ?></span>
                        <?php endif; ?>
                    </div>

                </div>

                <!-- 🔥 BUTTONS -->
                <div class="product-actions">

                    <button class="add-cart-btn" onclick="addToCart(<?= $product['id'] ?>)">
                        Add to Cart
                    </button>

                    <button class="buy-now-btn" onclick="buyNow(<?= $product['id'] ?>)">
                        Buy Now
                    </button>

                </div>

            </div>

            <?php endforeach; ?>

        </div>
        <div style="text-align:center;margin-top:30px;">
    <a href="<?= BASE_URL ?>shop.php" class="view-all-btn">
        View All Products →
    </a>
</div>

    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>