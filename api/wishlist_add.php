<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../config.php';

$data = json_decode(file_get_contents("php://input"), true);

$productId = (int)($data['product_id'] ?? 0);
$sessionId = session_id();

if (!$productId) {
    echo json_encode(['error' => 'Invalid product']);
    exit;
}

$db = getDB();

// check already exists
$stmt = $db->prepare("SELECT id FROM wishlist WHERE session_id=? AND product_id=?");
$stmt->execute([$sessionId, $productId]);

if ($stmt->fetch()) {
    echo json_encode(['success' => true, 'message' => 'Already added']);
    exit;
}

// insert
$stmt = $db->prepare("INSERT INTO wishlist (session_id, product_id) VALUES (?, ?)");
$stmt->execute([$sessionId, $productId]);

echo json_encode(['success' => true]);