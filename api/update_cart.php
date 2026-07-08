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
$cartId = (int)($data['cart_id'] ?? 0);
$quantity = max(1, (int)($data['quantity'] ?? 1));
$sessionId = session_id();

if (!$cartId) {
    echo json_encode(['error' => 'Invalid cart item']);
    exit;
}

$db = getDB();
$stmt = $db->prepare("UPDATE cart_items SET quantity = ? WHERE id = ? AND session_id = ?");
$stmt->execute([$quantity, $cartId, $sessionId]);

$stmt = $db->prepare("SELECT COALESCE(SUM(quantity),0) FROM cart_items WHERE session_id = ?");
$stmt->execute([$sessionId]);
$total = (int)$stmt->fetchColumn();

echo json_encode(['success' => true, 'cartCount' => $total]);
