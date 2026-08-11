<?php
require_once 'config/database.php';
$pageTitle = 'Gallery | Savanna Feast Catering';
$images = $pdo->query("SELECT * FROM gallery WHERE is_active = 1 ORDER BY id DESC")->fetchAll();
require 'includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Gallery</span>
        <h1>Food, styling and celebrations</h1>
        <p>A glimpse of our buffet setups, service team and completed events.</p>
    </div>
</section>

<section class="section">
    <div class="container gallery-grid">
        <?php foreach ($images as $image): ?>
            <button class="gallery-item" type="button" data-lightbox="<?= e($image['image_url']) ?>">
                <img src="<?= e($image['image_url']) ?>" alt="<?= e($image['caption']) ?>">
                <span><?= e($image['caption']) ?></span>
            </button>
        <?php endforeach; ?>
    </div>
</section>

<div class="lightbox" id="lightbox" aria-hidden="true">
    <button type="button" class="lightbox-close" aria-label="Close">×</button>
    <img src="" alt="Gallery preview">
</div>
<?php require 'includes/footer.php'; ?>
