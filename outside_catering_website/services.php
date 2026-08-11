<?php
require_once 'config/database.php';
$pageTitle = 'Catering Services | Savanna Feast';
$services = $pdo->query("SELECT * FROM services WHERE is_active = 1 ORDER BY name")->fetchAll();
require 'includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Our services</span>
        <h1>Catering for every kind of gathering</h1>
        <p>Choose a service below or request a custom combination for your event.</p>
    </div>
</section>

<section class="section">
    <div class="container card-grid three">
        <?php foreach ($services as $service): ?>
            <article class="image-card">
                <img src="<?= e($service['image_url']) ?>" alt="<?= e($service['name']) ?>">
                <div class="image-card-body">
                    <h2 class="h3"><?= e($service['name']) ?></h2>
                    <p><?= e($service['description']) ?></p>
                    <p class="muted"><strong>Includes:</strong> <?= e($service['includes_text']) ?></p>
                    <a class="btn btn-block" href="quote.php?service=<?= urlencode($service['name']) ?>">Request a Quote</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php require 'includes/footer.php'; ?>
