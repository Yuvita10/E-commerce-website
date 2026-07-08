<?php
session_start();
require_once __DIR__ . '/db.php';

define('BASE_URL', '/fashion-store/'); 

// Cart count
$sessionId = session_id();
$db = getDB();

$cartStmt = $db->prepare("SELECT COALESCE(SUM(quantity),0) as cnt FROM cart_items WHERE session_id = ?");
$cartStmt->execute([$sessionId]);
$cartCount = (int)$cartStmt->fetchColumn();

$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StyleHub — Women’s Fashion</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<<header class="site-header">
    <div class="header-inner container">

        <!-- LEFT: LOGO -->
        <a href="<?= BASE_URL ?>index.php" class="logo">
            <i class="fas fa-bag-shopping"></i>
            <span>Style<em>Hub</em></span>
        </a>

        <!-- CENTER: SEARCH BAR -->
        <form class="search-form" action="<?= BASE_URL ?>shop.php" method="GET">
            <input type="text" name="search" placeholder="Search saree, kurti, dresses...">
            <button type="submit">
                <i class="fas fa-search"></i>
            </button>
        </form>

        <!-- RIGHT: ICONS -->
        <div class="header-actions">

            <!-- Login -->
            <a href="<?= BASE_URL ?>login.php" title="Login / Signup">
                <i class="fas fa-user"></i>
            </a>

            <!-- Wishlist -->
            <!-- <a href="<?= BASE_URL ?>wishlist.php" title="Wishlist">
                <i class="fas fa-heart"></i>
            </a> -->

            <!-- Cart -->
            <a href="<?= BASE_URL ?>cart.php" class="cart-icon" title="Cart">
                <i class="fas fa-shopping-bag"></i>

                <?php if ($cartCount > 0): ?>
                    <span class="cart-badge"><?= $cartCount ?></span>
                <?php endif; ?>
            </a>

        </div>

    </div>
</header>