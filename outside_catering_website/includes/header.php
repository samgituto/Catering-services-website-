<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? APP_NAME;
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Professional outside catering for weddings, corporate events, birthdays and private celebrations.">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="<?= e(url()) ?>"><span class="brand-mark">SF</span><span>Savanna Feast</span></a>
        <button class="nav-toggle" type="button" aria-label="Toggle navigation">☰</button>
        <nav class="main-nav">
            <a href="<?= e(url()) ?>">Home</a>
            <a href="<?= e(url('about.php')) ?>">About</a>
            <a href="<?= e(url('services.php')) ?>">Services</a>
            <a href="<?= e(url('menus.php')) ?>">Menus</a>
            <a href="<?= e(url('packages.php')) ?>">Packages</a>
            <a href="<?= e(url('gallery.php')) ?>">Gallery</a>
            <a href="<?= e(url('blog.php')) ?>">Blog</a>
            <a href="<?= e(url('contact.php')) ?>">Contact</a>
            <?php if (is_customer()): ?>
                <a href="<?= e(url('customer/dashboard.php')) ?>">My Account</a>
            <?php else: ?>
                <a href="<?= e(url('customer/login.php')) ?>">Sign In</a>
            <?php endif; ?>
            <a class="btn btn-sm" href="<?= e(url('quote.php')) ?>">Request Quote</a>
        </nav>
    </div>
</header>
<?php if ($message = flash('success')): ?><div class="container alert success"><?= e($message) ?></div><?php endif; ?>
<?php if ($message = flash('error')): ?><div class="container alert error"><?= e($message) ?></div><?php endif; ?>
<main>
