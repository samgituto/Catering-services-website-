<?php
require_once 'config/database.php';
$slug = trim($_GET['slug'] ?? '');
$stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE slug = ? AND status = 'published' LIMIT 1");
$stmt->execute([$slug]);
$post = $stmt->fetch();

if (!$post) {
    http_response_code(404);
    $pageTitle = 'Article Not Found';
    require 'includes/header.php';
    echo '<section class="section"><div class="container"><h1>Article not found</h1><p>The article may have been removed.</p></div></section>';
    require 'includes/footer.php';
    exit;
}

$pageTitle = $post['title'] . ' | Savanna Feast';
require 'includes/header.php';
?>
<section class="article-hero">
    <div class="container narrow">
        <span class="tag"><?= e(date('d M Y', strtotime($post['published_at']))) ?></span>
        <h1><?= e($post['title']) ?></h1>
        <p><?= e($post['excerpt']) ?></p>
    </div>
</section>
<section class="section">
    <article class="container narrow article-content">
        <img class="article-image" src="<?= e($post['image_url']) ?>" alt="<?= e($post['title']) ?>">
        <?= $post['content'] ?>
        <a class="btn btn-dark" href="blog.php">Back to Blog</a>
    </article>
</section>
<?php require 'includes/footer.php'; ?>
