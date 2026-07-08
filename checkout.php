<?php
$pageTitle = 'Checkout';
require_once __DIR__ . '/includes/header.php';

$db = getDB();

$stmt = $db->prepare("
    SELECT ci.id as cart_id, ci.quantity, ci.size,
           p.id as product_id, p.name, p.image,
           p.price, p.sale_price
    FROM cart_items ci
    JOIN products p ON p.id = ci.product_id
    WHERE ci.session_id = ?
    ORDER BY ci.id DESC
");

$stmt->execute([$sessionId]);
$cartItems = $stmt->fetchAll();

if (empty($cartItems)) {
    header('Location: /cart.php');
    exit;
}

/* ================= CALCULATION ================= */
$subtotal = 0;

foreach ($cartItems as $item) {
    $price = $item['sale_price'] ?? $item['price'];
    $subtotal += $price * $item['quantity'];
}

/* 🇮🇳 INDIAN SHIPPING RULE */
$shipping = ($subtotal >= 999) ? 0 : 49;
$total = $subtotal + $shipping;

/* ================= FORMAT ================= */
function INR($amount) {
    return "₹" . number_format($amount, 2);
}
?>

<div class="container">
    <div style="padding:40px 0 20px;">
        <p class="breadcrumb">
            <a href="<?= BASE_URL ?>cart.php">
               <i class="fas fa-arrow-left"></i> Back to Bag
            </a>
        </p>
        <h1 class="page-title">Checkout</h1>
    </div>
</div>

<section class="checkout-section">
    <div class="container">

        <div class="checkout-layout">

            <!-- FORM -->
            <div>

                <form class="checkout-form-card" id="checkoutForm">
                    <h2>Shipping Information</h2>

                    <div class="form-grid">
                        <div class="form-group full">
                            <label>Full Name *</label>
                            <input type="text" name="full_name" required>
                        </div>

                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label>Phone *</label>
                            <input type="text" name="phone" required>
                        </div>

                        <div class="form-group full">
                            <label>Address *</label>
                            <input type="text" name="address" required>
                        </div>

                        <div class="form-group">
                            <label>City *</label>
                            <input type="text" name="city" required>
                        </div>

                        <div class="form-group">
                            <label>Pin Code</label>
                            <input type="text" name="zip">
                        </div>
                    </div>

                    <h2 style="margin-top:25px;">Payment</h2>

                    <p style="font-size:13px;color:gray;">
                        Cash on Delivery (COD) available 🇮🇳
                    </p>

                    <button type="submit" class="btn btn-primary" style="width:100%;padding:15px;margin-top:20px;">
                        Place Order — <?= INR($total) ?>
                    </button>

                </form>

                <div id="msg" style="margin-top:10px;"></div>

            </div>

            <!-- SUMMARY -->
            <div class="cart-summary">

                <h3>Order Summary</h3>

                <?php foreach ($cartItems as $item):
                    $price = $item['sale_price'] ?? $item['price'];
                ?>
                <div style="display:flex;gap:10px;margin-bottom:15px;">
                    <img src="<?= $item['image'] ?>" style="width:60px;height:70px;object-fit:cover;border-radius:8px;">
                    <div style="flex:1;">
                        <p style="font-size:13px;font-weight:600;">
                            <?= htmlspecialchars($item['name']) ?>
                        </p>
                        <p style="font-size:12px;color:gray;">
                            Qty: <?= $item['quantity'] ?>
                        </p>
                    </div>
                    <b><?= INR($price * $item['quantity']) ?></b>
                </div>
                <?php endforeach; ?>

                <hr>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span><?= INR($subtotal) ?></span>
                </div>

                <div class="summary-row">
                    <span>Shipping</span>
                    <span><?= $shipping == 0 ? "FREE" : INR($shipping) ?></span>
                </div>

                <div class="summary-row total">
                    <span>Total</span>
                    <span><?= INR($total) ?></span>
                </div>

            </div>

        </div>

    </div>
</section>
<script>

document.getElementById("checkoutForm").addEventListener("submit", async function(e){
    e.preventDefault();

    const form = this;
    const btn = form.querySelector("button[type='submit']");
    const msg = document.getElementById("msg");

    btn.disabled = true;
    btn.innerText = "Placing Order... ⏳";
back to bag 
    try {
        const data = Object.fromEntries(new FormData(form));

        const res = await fetch("api/checkout.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(data)
        });

        const result = await res.json();

        if (result.success) {
            msg.innerHTML = "🎉 Order Placed! ID: #" + result.order_id + " | Total: ₹" + result.total;

            setTimeout(() => {
                window.location.href = "ordersuccess.php?id=" + result.order_id;
            }, 1500);

        } else {
            msg.innerHTML = "❌ " + result.message;
        }

    } catch (err) {
        console.log(err);
        msg.innerHTML = "❌ Server error. Try again.";
    }

    btn.disabled = false;
    btn.innerText = "Place Order — ₹ Checkout";
});
</script>js 

<?php require_once __DIR__ . '/includes/footer.php'; ?>place