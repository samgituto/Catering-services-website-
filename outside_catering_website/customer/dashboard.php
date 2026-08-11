<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_customer();
$id = current_customer_id();
$stats = [];
foreach ([
    'quotes' => 'SELECT COUNT(*) FROM quote_requests WHERE customer_id = ?',
    'bookings' => 'SELECT COUNT(*) FROM bookings WHERE customer_id = ?',
    'upcoming' => "SELECT COUNT(*) FROM bookings WHERE customer_id = ? AND event_date >= CURDATE() AND status NOT IN ('Completed','Cancelled')",
    'payments' => "SELECT COALESCE(SUM(amount),0) FROM payments WHERE customer_id = ? AND status = 'Completed'",
] as $key => $sql) {
    $stmt = $pdo->prepare($sql); $stmt->execute([$id]); $stats[$key] = $stmt->fetchColumn();
}
$stmt = $pdo->prepare('SELECT * FROM bookings WHERE customer_id = ? ORDER BY event_date DESC LIMIT 5');
$stmt->execute([$id]); $recentBookings = $stmt->fetchAll();
$customerPageTitle = 'Dashboard';
require '_header.php';
?>
<div class="admin-page-heading"><div><h1>Welcome, <?= e($_SESSION['customer_name']) ?></h1><p>Track your catering requests, events and payments.</p></div><a class="btn" href="<?= e(url('quote.php')) ?>">Request New Quote</a></div>
<div class="stat-grid"><div class="stat-card"><span>My quotes</span><strong><?= (int)$stats['quotes'] ?></strong></div><div class="stat-card"><span>Bookings</span><strong><?= (int)$stats['bookings'] ?></strong></div><div class="stat-card"><span>Upcoming events</span><strong><?= (int)$stats['upcoming'] ?></strong></div><div class="stat-card"><span>Payments made</span><strong><?= money($stats['payments']) ?></strong></div></div>
<div class="table-card"><div class="table-card-head"><h2>Recent bookings</h2><a href="bookings.php">View all</a></div><div class="table-responsive"><table><thead><tr><th>Reference</th><th>Event</th><th>Date</th><th>Total</th><th>Paid</th><th>Status</th></tr></thead><tbody><?php if (!$recentBookings): ?><tr><td colspan="6">No bookings yet. An administrator can convert an approved quote into a booking.</td></tr><?php endif; ?><?php foreach ($recentBookings as $booking): ?><tr><td><a href="booking_view.php?id=<?= (int)$booking['id'] ?>"><?= e($booking['booking_reference']) ?></a></td><td><?= e($booking['event_type']) ?></td><td><?= e(date('d M Y', strtotime($booking['event_date']))) ?></td><td><?= money($booking['total_amount']) ?></td><td><?= money($booking['amount_paid']) ?></td><td><span class="status status-<?= strtolower(str_replace(' ', '-', $booking['status'])) ?>"><?= e($booking['status']) ?></span></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php require '_footer.php'; ?>
