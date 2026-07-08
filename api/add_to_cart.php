<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$productId = (int)($data['product_id'] ?? 0);
$size = trim($data['size'] ?? 'M');
$quantity = max(1, (int)($data['quantity'] ?? 1));
$sessionId = session_id();

if (!$productId) {
    echo json_encode(['error' => 'Invalid product']);
    exit;
}

$db = getDB();

// Check product exists
$stmt = $db->prepare("SELECT id, stock FROM products WHERE id = ?");
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    echo json_encode(['error' => 'Product not found']);
    exit;
}

// Check if already in cart
$stmt = $db->prepare("SELECT id, quantity FROM cart_items WHERE session_id = ? AND product_id = ? AND size = ?");
$stmt->execute([$sessionId, $productId, $size]);
$existing = $stmt->fetch();

if ($existing) {
    $newQty = $existing['quantity'] + $quantity;
    $stmt = $db->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
    $stmt->execute([$newQty, $existing['id']]);
} else {
    $stmt = $db->prepare("INSERT INTO cart_items (session_id, product_id, size, quantity) VALUES (?, ?, ?, ?)");
    $stmt->execute([$sessionId, $productId, $size, $quantity]);
}

// Get total cart count
$stmt = $db->prepare("SELECT COALESCE(SUM(quantity),0) FROM cart_items WHERE session_id = ?");
$stmt->execute([$sessionId]);
$total = (int)$stmt->fetchColumn();

echo json_encode(['success' => true, 'cartCount' => $total]);
