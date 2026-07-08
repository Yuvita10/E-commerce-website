<?php
session_start();

require_once __DIR__ . '/includes/header.php';

$slug = $_GET['slug'] ?? '';
$db = getDB();

/* ===== PRODUCT ===== */
$stmt = $db->prepare("
    SELECT p.*, c.name as cat_name, c.slug as cat_slug
    FROM products p
    JOIN categories c ON c.id = p.category_id
    WHERE p.slug = ?
");

$stmt->execute([$slug]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: /shop.php');
    exit;
}

/* ===== PRICE ===== */
$isOnSale = !empty($product['sale_price']) && $product['sale_price'] > 0;

/* ===== RELATED ===== */
$related = $db->prepare("
    SELECT p.*, c.name as cat_name
    FROM products p
    JOIN categories c ON c.id = p.category_id
    WHERE p.category_id = ? AND p.id != ?
    LIMIT 4
");

$related->execute([$product['category_id'], $product['id']]);
$relatedProducts = $related->fetchAll();
?>

<div class="container">

    <!-- BREADCRUMB -->
    <div class="breadcrumb-wrap">
        <a href="index.php">Home</a> /
        <a href="shop.php">Shop</a> /
        <?= htmlspecialchars($product['name']) ?>
    </div>

    <!-- PRODUCT -->
    <section class="product-detail">

        <div class="product-detail-grid">

            <!-- IMAGE -->
            <div class="product-gallery-main">
                <img src="<?= htmlspecialchars($product['image']) ?>"
                     alt="<?= htmlspecialchars($product['name']) ?>">
            </div>

            <!-- INFO -->
            <div class="product-detail-info">

                <div class="product-detail-cat">
                    <?= htmlspecialchars($product['cat_name']) ?>
                </div>

                <h1 class="product-detail-name">
                    <?= htmlspecialchars($product['name']) ?>
                </h1>

                <!-- PRICE -->
                <div class="product-detail-price">

                    <?php if ($isOnSale): ?>

                        <span class="price-sale">
                            ₹<?= number_format($product['sale_price'],2) ?>
                        </span>

                        <span class="old-price">
                            ₹<?= number_format($product['price'],2) ?>
                        </span>

                    <?php else: ?>

                        <span class="price-regular">
                            ₹<?= number_format($product['price'],2) ?>
                        </span>

                    <?php endif; ?>

                </div>

                <!-- DESC -->
                <p class="product-detail-desc">
                    <?= htmlspecialchars($product['description']) ?>
                </p>

                <!-- SIZE -->
                <div class="size-section">

                    <span class="size-label">
                        Select Size
                    </span>

                    <div class="size-options">

                        <?php foreach(['XS','S','M','L','XL'] as $size): ?>

                            <button class="size-btn <?= $size=='M'?'active':'' ?>"
                                    onclick="selectSize(this,'<?= $size ?>')">

                                <?= $size ?>

                            </button>

                        <?php endforeach; ?>

                    </div>

                </div>

                <!-- QTY -->
                <div class="qty-row">

                    <div class="qty-control">

                        <button onclick="changeQty(-1)">−</button>

                        <input type="number"
                               id="qtyInput"
                               value="1"
                               min="1"
                               max="<?= $product['stock'] ?>">

                        <button onclick="changeQty(1)">+</button>

                    </div>

                    <!-- BUTTON -->
                    <button class="add-to-cart-btn"
                            onclick="addProductToCart()">

                        Add To Cart

                    </button>
                     <button class="add-to-cart-btn">
                          
                        Buy Now

                    </button>
                </div>

                <!-- STOCK -->
                <?php if($product['stock'] < 10): ?>

                    <p class="low-stock">
                        Only <?= $product['stock'] ?> left in stock
                    </p>

                <?php endif; ?>

            </div>

        </div>

    </section>

    <!-- RELATED -->
    <?php if(!empty($relatedProducts)): ?>

        <section class="related-section">

            <h2>You May Also Like</h2>

            <div class="products-grid">

                <?php foreach($relatedProducts as $rp): ?>

                    <div class="product-card">

                        <a href="product.php?slug=<?= $rp['slug'] ?>">

                            <img src="<?= htmlspecialchars($rp['image']) ?>">

                        </a>

                        <div class="product-info">

                            <h4><?= htmlspecialchars($rp['name']) ?></h4>

                            <div class="product-price">

                                <?php if(!empty($rp['sale_price'])): ?>

                                    <span class="price-sale">
                                        ₹<?= number_format($rp['sale_price'],2) ?>
                                    </span>

                                    <span class="old-price">
                                        ₹<?= number_format($rp['price'],2) ?>
                                    </span>

                                <?php else: ?>

                                    <span class="price-regular">
                                        ₹<?= number_format($rp['price'],2) ?>
                                    </span>

                                <?php endif; ?>

                            </div>

                            <button class="add-cart-btn"
                                    onclick="addToCart(<?= $p['id'] ?>)">
                                    Add to Cart
                                </button>

                                <button class="buy-now-btn"
                                    onclick="buyNow(<?= $p['id'] ?>)">
                                    Buy Now
                                </button>
                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>

    <?php endif; ?>

</div>

<script>

let selectedSize = 'M';

/* SIZE */
function selectSize(btn,size){

    document.querySelectorAll('.size-btn')
    .forEach(b=>b.classList.remove('active'));

    btn.classList.add('active');

    selectedSize = size;
}

/* QTY */
function changeQty(change){

    const input = document.getElementById('qtyInput');

    let value = parseInt(input.value) + change;

    if(value < 1) value = 1;

    if(value > <?= $product['stock'] ?>){
        value = <?= $product['stock'] ?>;
    }

    input.value = value;
}

/* CART */
function addProductToCart(){

    const qty = document.getElementById('qtyInput').value;

    addToCart(
        <?= $product['id'] ?>,
        selectedSize,
        qty
    );
}

</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>