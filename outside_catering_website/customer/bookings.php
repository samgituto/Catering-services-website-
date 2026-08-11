<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_customer();
$stmt = $pdo->prepare('SELECT * FROM bookings WHERE customer_id = ? ORDER BY event_date DESC');
$stmt->execute([current_customer_id()]); $bookings = $stmt->fetchAll();
$customerPageTitle = 'My Bookings'; require '_header.php';
?>
<div class="admin-page-heading"><div><h1>My Bookings</h1><p>View confirmed events, balances and payment records.</p></div></div>
<div class="card-grid three"><?php if (!$bookings): ?><div class="detail-card"><h2>No bookings yet</h2><p>Your approved quote will appear here after the catering team creates a booking.</p></div><?php endif; ?><?php foreach ($bookings as $booking): ?><article class="detail-card"><span class="status status-<?= strtolower(str_replace(' ', '-', $booking['status'])) ?>"><?= e($booking['status']) ?></span><h2 class="h3"><?= e($booking['event_type']) ?></h2><p><strong><?= e(date('d M Y', strtotime($booking['event_date']))) ?></strong><br><?= e($booking['event_location']) ?></p><p>Total: <?= money($booking['total_amount']) ?><br>Balance: <?= money(booking_balance($booking)) ?></p><a class="btn btn-block" href="booking_view.php?id=<?= (int)$booking['id'] ?>">View Booking</a></article><?php endforeach; ?></div>
<?php require '_footer.php'; ?>
