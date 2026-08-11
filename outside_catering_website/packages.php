<?php
require_once 'config/database.php';
$pageTitle = 'Catering Packages | Savanna Feast';
$packages = $pdo->query("SELECT * FROM packages WHERE is_active = 1 ORDER BY starting_price")->fetchAll();
require 'includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Catering packages</span>
        <h1>Clear options for different event needs</h1>
        <p>Prices are estimates and may change with location, menu choice, staffing and equipment.</p>
    </div>
</section>

<section class="section">
    <div class="container card-grid three">
        <?php foreach ($packages as $package): ?>
            <article class="price-card <?= $package['is_featured'] ? 'featured' : '' ?>">
                <?php if ($package['is_featured']): ?><span class="featured-ribbon">Most Popular</span><?php endif; ?>
                <span class="tag"><?= e($package['recommended_for']) ?></span>
                <h2 class="h3"><?= e($package['name']) ?></h2>
                <div class="price">KSh <?= number_format((float)$package['starting_price']) ?>+</div>
                <p><?= e($package['description']) ?></p>
                <div class="package-includes"><?= nl2br(e($package['includes_text'])) ?></div>
                <a class="btn btn-block" href="quote.php?package=<?= urlencode($package['name']) ?>">Request This Package</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php require 'includes/footer.php'; ?>
