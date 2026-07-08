<?php
$pageTitle = 'Shop';
require_once __DIR__ . '/includes/header.php';

$db = getDB();

/* ================= FILTERS ================= */
$category  = $_GET['category'] ?? '';
$search    = $_GET['search'] ?? '';
$sort      = $_GET['sort'] ?? 'newest';

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;
$offset = ($page - 1) * $perPage;

/* ================= QUERY BUILD ================= */
$where = [];
$params = [];

/* SEARCH */
if (!empty($search)) {
    $where[] = "(p.name LIKE ? OR p.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

/* CATEGORY */
if (!empty($category)) {
    $where[] = "c.slug = ?";
    $params[] = $category;
}

$whereSql = '';
if (!empty($where)) {
    $whereSql = "WHERE " . implode(" AND ", $where);
}

/* ================= SORT ================= */
$orderMap = [
    'newest'     => 'p.created_at DESC',
    'price-asc'  => 'p.price ASC',
    'price-desc' => 'p.price DESC',
    'name'       => 'p.name ASC',
];

$orderBy = $orderMap[$sort] ?? $orderMap['newest'];

/* ================= COUNT ================= */
$countStmt = $db->prepare("
    SELECT COUNT(*)
    FROM products p
    JOIN categories c ON c.id = p.category_id
    $whereSql
");

$countStmt->execute($params);
$totalProducts = (int)$countStmt->fetchColumn();

$totalPages = max(1, ceil($totalProducts / $perPage));

/* ================= PRODUCTS ================= */
$stmt = $db->prepare("
    SELECT p.*, c.name AS cat_name, c.slug AS cat_slug
    FROM products p
    JOIN categories c ON c.id = p.category_id
    $whereSql
    ORDER BY $orderBy
    LIMIT $perPage OFFSET $offset
");

$stmt->execute($params);
$products = $stmt->fetchAll();

/* ================= CATEGORIES ================= */
$allCategories = $db->query("SELECT * FROM categories")->fetchAll();
?>

<!-- ================= HERO ================= -->
<div class="shop-hero">
    <div class="container">

        <p class="breadcrumb">
            <a href="<?= BASE_URL ?>index.php">Home</a> / Shop

            <?php if ($category): ?>
                / <?= htmlspecialchars($category) ?>
            <?php endif; ?>

            <?php if ($search): ?>
                / Search: "<?= htmlspecialchars($search) ?>"
            <?php endif; ?>
        </p>

        <h1>
            <?php
                if ($search) echo 'Search Results';
                elseif ($category) echo ucfirst($category);
                else echo 'All Products';
            ?>
        </h1>

        <p><?= $totalProducts ?> items found</p>

    </div>
</div>

<!-- ================= SHOP ================= -->
<div class="container">

    <div class="shop-layout">

        <!-- ================= FILTERS ================= -->
        <aside class="filters-sidebar">

            <h3>Categories</h3>

            <div class="filter-options">

                <label class="filter-option">
                    <input type="radio" name="category" value=""
                        <?= $category=='' ? 'checked' : '' ?>>
                    <span>All</span>
                </label>

                <?php foreach ($allCategories as $cat): ?>

                    <label class="filter-option">

                        <input
                            type="radio"
                            name="category"
                            value="<?= htmlspecialchars($cat['slug']) ?>"
                            <?= $category === $cat['slug'] ? 'checked' : '' ?>
                        >

                        <span><?= htmlspecialchars($cat['name']) ?></span>

                    </label>

                <?php endforeach; ?>

            </div>

            <button class="filter-btn" onclick="applyFilters()">
                Apply Filter
            </button>

            <a href="<?= BASE_URL ?>shop.php" class="clear-filter">
                Clear All
            </a>

        </aside>

        <!-- ================= PRODUCTS ================= -->
        <section class="shop-products">

            <!-- TOOLBAR -->
            <div class="shop-toolbar">

                <span>
                    Showing <?= count($products) ?> of <?= $totalProducts ?>
                </span>

                <select id="sortSelect" onchange="applyFilters()">

                    <option value="newest"
                        <?= $sort=='newest' ? 'selected' : '' ?>>
                        Newest
                    </option>

                    <option value="price-asc"
                        <?= $sort=='price-asc' ? 'selected' : '' ?>>
                        Low to High
                    </option>

                    <option value="price-desc"
                        <?= $sort=='price-desc' ? 'selected' : '' ?>>
                        High to Low
                    </option>

                    <option value="name"
                        <?= $sort=='name' ? 'selected' : '' ?>>
                        Name A-Z
                    </option>

                </select>

            </div>

            <!-- EMPTY -->
            <?php if (empty($products)): ?>

                <div class="empty-products">
                    <h3>No products found</h3>
                    <p>Try another category or search</p>
                </div>

            <?php else: ?>

                <!-- GRID -->
                <div class="products-grid">

                    <?php foreach ($products as $p): ?>

                        <div class="product-card">

                            <!-- WISHLIST -->
                            <button class="wishlist-btn"
                                onclick="addToWishlist(<?= $p['id'] ?>)">
                                <i class="fas fa-heart"></i>
                            </button>

                            <!-- IMAGE -->
                            <div class="product-img-wrap">

                                <a href="<?= BASE_URL ?>product.php?slug=<?= htmlspecialchars($p['slug']) ?>">

                                    <img
                                        src="<?= htmlspecialchars($p['image']) ?>"
                                        alt="<?= htmlspecialchars($p['name']) ?>"
                                    >

                                </a>

                                <?php if (!empty($p['sale_price'])): ?>

                                    <span class="product-badge sale">
                                        Sale
                                    </span>

                                <?php endif; ?>

                            </div>

                            <!-- INFO -->
                            <div class="product-info">

                                <p class="product-cat">
                                    <?= htmlspecialchars($p['cat_name']) ?>
                                </p>

                                <h3 class="product-name">

                                    <a href="<?= BASE_URL ?>product.php?slug=<?= htmlspecialchars($p['slug']) ?>">

                                        <?= htmlspecialchars($p['name']) ?>

                                    </a>

                                </h3>

                                <!-- PRICE -->
                                <div class="product-price">

                                    <?php if (!empty($p['sale_price'])): ?>

                                        <span class="sale-price">
                                            ₹<?= number_format($p['sale_price'], 2) ?>
                                        </span>

                                        <span class="old-price">
                                            ₹<?= number_format($p['price'], 2) ?>
                                        </span>

                                    <?php else: ?>

                                        <span class="regular-price">
                                            ₹<?= number_format($p['price'], 2) ?>
                                        </span>

                                    <?php endif; ?>

                                </div>

                            </div>

                            <!-- ACTIONS -->
                            <div class="product-actions">

                                <button class="add-cart-btn"
                                    onclick="addToCart(<?= $p['id'] ?>)">
                                    Add to Cart
                                </button>

                               <button type="button" class="add-to-cart-btn" onclick="buyNow(<?= $p['id'] ?>)">
                                  Buy Now
                                </button>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

            <!-- PAGINATION -->
            <?php if ($totalPages > 1): ?>

                <div class="pagination">

                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                        <?php
                        $query = $_GET;
                        $query['page'] = $i;
                        ?>

                        <a href="?<?= http_build_query($query) ?>"
                           class="<?= $i == $page ? 'active' : '' ?>">

                            <?= $i ?>

                        </a>

                    <?php endfor; ?>

                </div>

            <?php endif; ?>

        </section>

    </div>

</div>

<!-- ================= JS ================= -->
<script>

function applyFilters() {

    const params = new URLSearchParams();

    const selectedCategory =
        document.querySelector('input[name="category"]:checked');

    if (selectedCategory && selectedCategory.value) {
        params.set('category', selectedCategory.value);
    }

    const sort = document.getElementById('sortSelect').value;

    if (sort) {
        params.set('sort', sort);
    }

    window.location.search = params.toString();
}

/* BUY NOW */

 

function buyNow(id) {
    console.log("Clicked product id:", id); // testing ke liye

    if (!id) {
        alert("Product ID missing!");
        return;
    }

    window.location.href = "checkout.php?id=" + id;
}



</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>