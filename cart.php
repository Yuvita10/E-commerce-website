<?php
$pageTitle = 'Shopping Bag';
require_once __DIR__ . '/includes/header.php';

$db = getDB();

$stmt = $db->prepare("
    SELECT ci.id as cart_id, ci.quantity, ci.size,
           p.id as product_id, p.name, p.slug, p.image,
           p.price, p.sale_price,
           c.name as cat_name
    FROM cart_items ci
    JOIN products p ON p.id = ci.product_id
    JOIN categories c ON c.id = p.category_id
    WHERE ci.session_id = ?
    ORDER BY ci.id DESC
");

$stmt->execute([$sessionId]);
$cartItems = $stmt->fetchAll();

$subtotal = 0;

foreach ($cartItems as $item) {
    $price = $item['sale_price'] ?? $item['price'];
    $subtotal += $price * $item['quantity'];
}

$shipping = $subtotal >= 75 ? 0 : ($subtotal > 0 ? 8.99 : 0);
$total = $subtotal + $shipping;

/* ================= FORMAT FUNCTION ================= */
function formatINR($amount) {
    return "₹" . number_format($amount, 2);
}
?>

<div class="container">
    <div style="padding:40px 0 20px;">
        <h1 class="page-title">
            <i class="fas fa-shopping-bag" style="color:var(--rose-dark);margin-right:10px;"></i>
            My Bag
        </h1>
        <p style="color:var(--gray);">
            <?= count($cartItems) ?> item<?= count($cartItems) !== 1 ? 's' : '' ?>
        </p>
    </div>
</div>

<section class="cart-section">
    <div class="container">

        <?php if (empty($cartItems)): ?>

            <div class="empty-cart">
                <i class="fas fa-bag-shopping"></i>
                <h3>Your bag is empty</h3>
                <p>Looks like you haven't added anything yet. Let's change that!</p>
                <a href="/shop.php" class="btn btn-primary">Start Shopping</a>
            </div>

        <?php else: ?>

        <div class="cart-layout">

            <!-- CART ITEMS -->
            <div>

                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody id="cartBody">

                        <?php foreach ($cartItems as $item):

                            $price = $item['sale_price'] ?? $item['price'];
                            $lineTotal = $price * $item['quantity'];

                        ?>

                        <tr data-item-price="<?= $price ?>" id="cart-row-<?= $item['cart_id'] ?>">

                            <!-- PRODUCT -->
                            <td>
                                <div class="cart-product">
                                    <img src="<?= htmlspecialchars($item['image']) ?>" class="cart-product-img">

                                    <div>
                                        <p class="cart-product-name">
                                            <?= htmlspecialchars($item['name']) ?>
                                        </p>

                                        <p class="cart-product-size">
                                            Size: <?= htmlspecialchars($item['size']) ?>
                                        </p>

                                        <?php if ($item['sale_price']): ?>
                                            <p style="font-size:12px;color:var(--rose-dark);font-weight:600;">
                                                On Sale
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>

                            <!-- PRICE -->
                            <td style="font-weight:600;">
                                <?= formatINR($price) ?>
                            </td>

                            <!-- QTY -->
                            <td>
                                <div class="cart-qty">
                                    <button onclick="changeCartQty(<?= $item['cart_id'] ?>, -1)">−</button>

                                    <input type="number"
                                           value="<?= $item['quantity'] ?>"
                                           min="1"
                                           id="qty-<?= $item['cart_id'] ?>"
                                           onchange="changeCartQty(<?= $item['cart_id'] ?>, 0)">

                                    <button onclick="changeCartQty(<?= $item['cart_id'] ?>, 1)">+</button>
                                </div>
                            </td>

                            <!-- LINE TOTAL -->
                            <td class="line-total" style="font-weight:700;">
                                <?= formatINR($lineTotal) ?>
                            </td>

                            <!-- REMOVE -->
                            <td>
                                <button class="remove-btn"
                                        onclick="removeFromCart(<?= $item['cart_id'] ?>, document.getElementById('cart-row-<?= $item['cart_id'] ?>'))">
                                    <i class="fas fa-trash-can"></i>
                                </button>
                            </td>

                        </tr>

                        <?php endforeach; ?>

                    </tbody>
                </table>

                <div style="display:flex;justify-content:space-between;margin-top:28px;flex-wrap:wrap;gap:12px;">
                    <a href="<?= BASE_URL ?>shop.php" class="btn btn-rose-outline">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                </div>

            </div>

            <!-- SUMMARY -->
            <div class="cart-summary">

                <h3>Order Summary</h3>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="subtotal"><?= formatINR($subtotal) ?></span>
                </div>

                <div class="summary-row">
                    <span>Shipping</span>proceed
                    <span id="shipping">
                        <?= $shipping === 0 ? 'FREE' : formatINR($shipping) ?>
                    </span>
                </div>

                <?php if ($subtotal < 75 && $subtotal > 0): ?>
                    <div style="font-size:12px;color:var(--rose);margin-bottom:12px;">
                        Add <?= formatINR(75 - $subtotal) ?> more for free shipping!
                    </div>
                <?php endif; ?>

                <div class="summary-row total">
                    <span>Total</span>
                    <span id="order-total"><?= formatINR($total) ?></span>
                </div>

                <a href="<?= BASE_URL ?>checkout.php" class="checkout-btn">
                    Proceed to Checkout <i class="fas fa-arrow-right"></i>
                </a>

                <div style="text-align:center;margin-top:16px;">
                    <p style="font-size:12px;color:var(--gray);">
                        <i class="fas fa-lock"></i> Secure & encrypted checkout
                    </p>
                </div>

            </div>

        </div>

        <?php endif; ?>

    </div>
</section>

<script>
function changeCartQty(cartId, delta) {
    const input = document.getElementById('qty-' + cartId);
    if (!input) return;

    let val = parseInt(input.value) + delta;
    if (delta === 0) val = parseInt(input.value);
    val = Math.max(1, val);

    input.value = val;

    updateCartQty(cartId, val);
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>