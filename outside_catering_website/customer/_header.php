<?php
require_once __DIR__ . '/../includes/functions.php';
require_customer();
$customerPageTitle = $customerPageTitle ?? 'My Account';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($customerPageTitle) ?> | <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body class="admin-body">
<div class="admin-layout customer-layout">
    <aside class="admin-sidebar customer-sidebar">
        <a class="brand brand-light" href="<?= e(url('customer/dashboard.php')) ?>"><span class="brand-mark">SF</span><span>My Account</span></a>
        <nav>
            <a href="<?= e(url('customer/dashboard.php')) ?>">Dashboard</a>
            <a href="<?= e(url('customer/quotes.php')) ?>">My Quotes</a>
            <a href="<?= e(url('customer/bookings.php')) ?>">My Bookings</a>
            <a href="<?= e(url('customer/profile.php')) ?>">Profile</a>
            <a href="<?= e(url('quote.php')) ?>">New Quote</a>
            <a href="<?= e(url()) ?>">Website</a>
            <a href="<?= e(url('customer/logout.php')) ?>">Sign Out</a>
        </nav>
    </aside>
    <div class="admin-main">
        <header class="admin-topbar"><div><small>Customer account</small><strong><?= e($_SESSION['customer_name'] ?? '') ?></strong></div></header>
        <div class="admin-content">
            <?php if ($message = flash('success')): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?>
            <?php if ($message = flash('error')): ?><div class="alert error"><?= e($message) ?></div><?php endif; ?>
