<?php

$supplies = require __DIR__ . '/../src/data/supplies.php';
require __DIR__ . '/../src/helpers/function.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$supply = findSupplyById($supplies, $id);

require __DIR__ . '/../views/header.php';
?>

<section class="dashboard-section">
    <div class="container">
        <?php if ($supply): ?>
            <?php $statusText = getSupplyStatus($supply['quantity']); ?>
            <div class="detail-card">
                <img class="detail-image" src="<?php echo htmlspecialchars($supply['image']); ?>" alt="<?php echo htmlspecialchars($supply['name']); ?>">

                <div class="detail-content">
                    <small class="product-category"><?php echo htmlspecialchars($supply['group']); ?></small>
                    <h2><?php echo htmlspecialchars($supply['name']); ?></h2>
                    <p><strong>Brand:</strong> <?php echo htmlspecialchars($supply['brand']); ?></p>
                    <p><strong>Unit:</strong> <?php echo htmlspecialchars($supply['unit']); ?></p>
                    <p><strong>Quantity:</strong> <?php echo $supply['quantity']; ?></p>
                    <p><strong>Price:</strong> $<?php echo number_format($supply['price'], 2); ?></p>
                    <p>
                        <strong>Status:</strong>
                        <span class="badge <?php echo getStatusClass($statusText); ?>">
                            <?php echo htmlspecialchars($statusText); ?>
                        </span>
                    </p>

                    <a class="btn btn-dark" href="/supplies.php">Back to Supplies</a>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-box">
                <h2>Supply not found</h2>
                <a class="btn btn-dark" href="/supplies.php">Back to Supplies</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/../views/footer.php'; ?>