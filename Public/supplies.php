<?php

$supplies = require __DIR__ . '/../src/data/supplies.php';
require __DIR__ . '/../src/helpers/function.php';

$keyword = $_GET['keyword'] ?? '';
$group = $_GET['group'] ?? 'all';
$status = $_GET['status'] ?? 'all';

$filteredSupplies = searchSupplies($supplies, $keyword);
$filteredSupplies = filterSupplies($filteredSupplies, $group, $status);

$totalLines = count($supplies);
$availableLines = getAvailableCount($supplies);
$totalItems = getTotalQuantity($supplies);
$groups = getGroups($supplies);

require __DIR__ . '/../views/header.php';
?>

<section class="dashboard-section">
    <div class="container">
        <h2 class="dashboard-title">Inventory Dashboard</h2>

        <div class="stats-grid">
            <div class="stat-box stat-blue">
                <span>Total Supply Lines</span>
                <strong><?php echo $totalLines; ?></strong>
            </div>

            <div class="stat-box stat-green">
                <span>Available Lines</span>
                <strong><?php echo $availableLines; ?></strong>
            </div>

            <div class="stat-box stat-cyan">
                <span>Total Items in Stock</span>
                <strong><?php echo $totalItems; ?></strong>
            </div>
        </div>

        <form method="GET" class="filter-bar">
            <input
                type="text"
                name="keyword"
                placeholder="Search by name, group, or brand"
                value="<?php echo htmlspecialchars($keyword); ?>"
            >

            <select name="group">
                <option value="all">All Groups</option>
                <?php foreach ($groups as $itemGroup): ?>
                    <option value="<?php echo htmlspecialchars($itemGroup); ?>" <?php echo $group === $itemGroup ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($itemGroup); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="status">
                <option value="all">All Statuses</option>
                <option value="Available" <?php echo $status === 'Available' ? 'selected' : ''; ?>>Available</option>
                <option value="Low Stock" <?php echo $status === 'Low Stock' ? 'selected' : ''; ?>>Low Stock</option>
                <option value="Out of Stock" <?php echo $status === 'Out of Stock' ? 'selected' : ''; ?>>Out of Stock</option>
            </select>

            <button type="submit" class="btn btn-dark">Search / Filter</button>
        </form>

        <h2 class="catalog-title">Medical Supply Catalog</h2>

        <?php if (count($filteredSupplies) > 0): ?>
            <div class="product-grid">
                <?php foreach ($filteredSupplies as $supply): ?>
                    <?php $statusText = getSupplyStatus($supply['quantity']); ?>
                    <div class="product-card">
                        <img src="<?php echo htmlspecialchars($supply['image']); ?>" alt="<?php echo htmlspecialchars($supply['name']); ?>">
                        <div class="product-body">
                            <small class="product-category"><?php echo htmlspecialchars($supply['group']); ?></small>
                            <span class="badge <?php echo getStatusClass($statusText); ?>">
                                <?php echo htmlspecialchars($statusText); ?>
                            </span>

                            <h3><?php echo htmlspecialchars($supply['name']); ?></h3>
                            <p class="product-brand">By <?php echo htmlspecialchars($supply['brand']); ?></p>

                            <div class="product-meta">
                                <div class="price">$<?php echo number_format($supply['price'], 2); ?></div>
                                <div class="qty">Qty: <?php echo $supply['quantity']; ?></div>
                            </div>

                            <a class="btn btn-dark full-width" href="/supply-detail.php?id=<?php echo $supply['id']; ?>">
                                View Details
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-box">
                <h3>No matching supplies found</h3>
                <p>Try another keyword or filter option.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/../views/footer.php'; ?>