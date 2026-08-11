<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$adminPageTitle = $adminPageTitle ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title><?= e($adminPageTitle) ?> | Savanna Feast Admin</title><link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>"></head>
<body class="admin-body">
<div class="admin-layout">
<aside class="admin-sidebar"><a class="brand brand-light" href="<?= e(url('admin/dashboard.php')) ?>"><span class="brand-mark">SF</span><span>Admin</span></a><nav>
<a href="<?= e(url('admin/dashboard.php')) ?>">Dashboard</a><a href="<?= e(url('admin/quotes.php')) ?>">Quotes</a><a href="<?= e(url('admin/bookings.php')) ?>">Bookings</a><a href="<?= e(url('admin/payments.php')) ?>">Payments</a><a href="<?= e(url('admin/customers.php')) ?>">Customers</a><a href="<?= e(url('admin/assignments.php')) ?>">Staff Assignments</a><a href="<?= e(url('admin/inventory_transactions.php')) ?>">Inventory</a><a href="<?= e(url('admin/messages.php')) ?>">Messages</a>
<div class="sidebar-label">Website content</div><a href="<?= e(url('admin/crud.php?entity=services')) ?>">Services</a><a href="<?= e(url('admin/crud.php?entity=menu_items')) ?>">Menu Items</a><a href="<?= e(url('admin/crud.php?entity=menu_categories')) ?>">Menu Categories</a><a href="<?= e(url('admin/crud.php?entity=packages')) ?>">Packages</a><a href="<?= e(url('admin/crud.php?entity=gallery')) ?>">Gallery</a><a href="<?= e(url('admin/crud.php?entity=testimonials')) ?>">Testimonials</a><a href="<?= e(url('admin/crud.php?entity=blog_posts')) ?>">Blog Posts</a><a href="<?= e(url('admin/crud.php?entity=staff')) ?>">Staff</a><a href="<?= e(url('admin/crud.php?entity=inventory_items')) ?>">Stock Items</a>
<div class="sidebar-label">System</div><a href="<?= e(url('admin/mail_log.php')) ?>">Email Log</a><a href="<?= e(url()) ?>" target="_blank">View Website</a><a href="<?= e(url('admin/logout.php')) ?>">Logout</a></nav></aside>
<div class="admin-main"><header class="admin-topbar"><div><small>Signed in as</small><strong><?= e($_SESSION['admin_name'] ?? 'Administrator') ?></strong></div></header><div class="admin-content">
<?php if ($message=flash('success')): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?><?php if ($message=flash('error')): ?><div class="alert error"><?= e($message) ?></div><?php endif; ?>
