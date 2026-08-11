<?php
require_once 'config/database.php';
$pageTitle = 'Catering Blog | Savanna Feast';
$posts = $pdo->query("SELECT * FROM blog_posts WHERE status = 'published' ORDER BY published_at DESC")->fetchAll();
require 'includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Planning resources</span>
        <h1>Ideas for better catered events</h1>
        <p>Practical guidance on menus, guest numbers, budgeting and event preparation.</p>
    </div>
</section>

<section class="section">
    <div class="container card-grid three">
        <?php foreach ($posts as $post): ?>
            <article class="image-card">
                <img src="<?= e($post['image_url']) ?>" alt="<?= e($post['title']) ?>">
                <div class="image-card-body">
                    <span class="tag"><?= e(date('d M Y', strtotime($post['published_at']))) ?></span>
                    <h2 class="h3"><?= e($post['title']) ?></h2>
                    <p><?= e($post['excerpt']) ?></p>
                    <a class="text-link" href="blog_post.php?slug=<?= urlencode($post['slug']) ?>">Read article →</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php require 'includes/footer.php'; ?>
