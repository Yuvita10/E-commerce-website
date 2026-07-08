<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$sessionId = session_id();
$db = getDB();

/* ================= VALIDATION ================= */
$required = ['full_name','email','phone','address','city'];

foreach ($required as $field) {
    if (empty($data[$field])) {
        echo json_encode([
            'success' => false,
            'message' => 'Please fill all required fields.'
        ]);
        exit;
    }
}

/* ================= GET CART ================= */
$stmt = $db->prepare("
    SELECT ci.product_id, ci.quantity, ci.size,
           p.price, p.sale_price, p.name
    FROM cart_items ci
    JOIN products p ON p.id = ci.product_id
    WHERE ci.session_id = ?
");

$stmt->execute([$sessionId]);
$cartItems = $stmt->fetchAll();

if (empty($cartItems)) {
    echo json_encode([
        'success' => false,
        'message' => 'Cart is empty.'
    ]);
    exit;
}

/* ================= CALCULATION (INR) ================= */
$subtotal = 0;

foreach ($cartItems as $item) {
    $price = $item['sale_price'] ?? $item['price'];
    $subtotal += $price * $item['quantity'];
}

/* 🇮🇳 Indian shipping rule */
$shipping = ($subtotal >= 999) ? 0 : 49;
$total = $subtotal + $shipping;

/* ================= ORDER ================= */
try {

    $db->beginTransaction();

    $stmt = $db->prepare("
        INSERT INTO orders
        (full_name, email, phone, address, city, subtotal, shipping, total, payment_status, order_status, created_at)
        VALUES (?,?,?,?,?,?,?,?,?,?,NOW())
    ");

    $stmt->execute([
        $data['full_name'],
        $data['email'],
        $data['phone'],
        $data['address'],
        $data['city'],
        $subtotal,
        $shipping,
        $total,
        'COD',
        'Processing'
    ]);

    $orderId = $db->lastInsertId();

    foreach ($cartItems as $item) {
        $price = $item['sale_price'] ?? $item['price'];

        $stmt = $db->prepare("
            INSERT INTO order_items
            (order_id, product_id, size, quantity, price)
            VALUES (?,?,?,?,?)
        ");

        $stmt->execute([
            $orderId,
            $item['product_id'],
            $item['size'],
            $item['quantity'],
            $price
        ]);
    }

    $db->prepare("DELETE FROM cart_items WHERE session_id = ?")
       ->execute([$sessionId]);

    $db->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Order placed successfully 🎉',
        'order_id' => $orderId,
        'total' => $total
    ]);

} catch (Exception $e) {

    $db->rollBack();

    echo json_encode([
        'success' => false,
        'message' => 'Order failed. Try again.'
    ]);
}