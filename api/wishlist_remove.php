<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../config.php';

$data = json_decode(file_get_contents("php://input"), true);

$id = (int)($data['id'] ?? 0);

$db = getDB();
$stmt = $db->prepare("DELETE FROM wishlist WHERE id=?");
$stmt->execute([$id]);

echo json_encode(['success' => true]);