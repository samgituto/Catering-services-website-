<?php
require_once 'config/database.php';
$pageTitle = 'Menus | Savanna Feast Catering';

$category = trim($_GET['category'] ?? '');
$categories = $pdo->query("SELECT * FROM menu_categories ORDER BY name")->fetchAll();

if ($category !== '') {
    $stmt = $pdo->prepare("
        SELECT mi.*, mc.name AS category_name
        FROM menu_items mi
        JOIN menu_categories mc ON mc.id = mi.category_id
        WHERE mi.is_active = 1 AND mc.slug = ?
        ORDER BY mi.name
    ");
    $stmt->execute([$category]);
    $items = $stmt->fetchAll();
} else {
    $items = $pdo->query("
        SELECT mi.*, mc.name AS category_name
        FROM menu_items mi
        JOIN menu_categories mc ON mc.id = mi.category_id
        WHERE mi.is_active = 1
        ORDER BY mc.name, mi.name
    ")->fetchAll();
}

require 'includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Our menus</span>
        <h1>Familiar favourites and flexible choices</h1>
        <p>Use our menu as a starting point. We can customize dishes for your event and guests.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="filter-bar">
            <a class="<?= $category === '' ? 'active' : '' ?>" href="menus.php">All</a>
            <?php foreach ($categories as $cat): ?>
                <a class="<?= $category === $cat['slug'] ? 'active' : '' ?>" href="menus.php?category=<?= e($cat['slug']) ?>"><?= e($cat['name']) ?></a>
            <?php endforeach; ?>
        </div>

        <div class="card-grid three">
            <?php foreach ($items as $item): ?>
                <article class="menu-card">
                    <img src="<?= e($item['image_url']) ?>" alt="<?= e($item['name']) ?>">
                    <div class="menu-card-body">
                        <div class="menu-card-top">
                            <span class="tag"><?= e($item['category_name']) ?></span>
                            <?php if ($item['price_per_person'] !== null): ?>
                                <strong>KSh <?= number_format((float)$item['price_per_person']) ?>/person</strong>
                            <?php endif; ?>
                        </div>
                        <h2 class="h3"><?= e($item['name']) ?></h2>
                        <p><?= e($item['description']) ?></p>
                        <div class="diet-labels">
                            <?php if ($item['is_vegetarian']): ?><span>Vegetarian</span><?php endif; ?>
                            <?php if ($item['is_halal']): ?><span>Halal</span><?php endif; ?>
                            <?php if ($item['is_gluten_free']): ?><span>Gluten-free</span><?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require 'includes/footer.php'; ?>
