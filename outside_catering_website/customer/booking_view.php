<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_customer();
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM bookings WHERE id = ? AND customer_id = ?');
$stmt->execute([$id, current_customer_id()]); $booking = $stmt->fetch();
if (!$booking) { http_response_code(404); exit('Booking not found.'); }
$stmt = $pdo->prepare('SELECT * FROM payments WHERE booking_id = ? ORDER BY created_at DESC');
$stmt->execute([$id]); $payments = $stmt->fetchAll();
$stmt = $pdo->prepare('SELECT sa.*, s.full_name, s.role FROM staff_assignments sa JOIN staff s ON s.id = sa.staff_id WHERE sa.booking_id = ? ORDER BY sa.reporting_time');
$stmt->execute([$id]); $assignments = $stmt->fetchAll();
$customerPageTitle = $booking['booking_reference']; require '_header.php';
?>
<div class="admin-page-heading"><div><h1><?= e($booking['booking_reference']) ?></h1><p><?= e($booking['event_type']) ?> · <?= e(date('d M Y', strtotime($booking['event_date']))) ?></p></div><a class="btn btn-sm" href="bookings.php">Back</a></div>
<div class="detail-grid"><section class="detail-card"><h2>Event details</h2><dl><dt>Status</dt><dd><?= e($booking['status']) ?></dd><dt>Date</dt><dd><?= e(date('d M Y', strtotime($booking['event_date']))) ?></dd><dt>Time</dt><dd><?= e(substr($booking['start_time'],0,5)) ?></dd><dt>Location</dt><dd><?= e($booking['event_location']) ?></dd><dt>Guests</dt><dd><?= (int)$booking['guest_count'] ?></dd><dt>Package</dt><dd><?= e($booking['package_name'] ?: 'Custom') ?></dd></dl></section><section class="detail-card"><h2>Payment summary</h2><dl><dt>Total</dt><dd><?= money($booking['total_amount']) ?></dd><dt>Paid</dt><dd><?= money($booking['amount_paid']) ?></dd><dt>Balance</dt><dd><strong><?= money(booking_balance($booking)) ?></strong></dd><dt>Due date</dt><dd><?= $booking['payment_due_date'] ? e(date('d M Y', strtotime($booking['payment_due_date']))) : 'Not set' ?></dd></dl><?php if (booking_balance($booking) > 0 && $booking['status'] !== 'Cancelled'): ?><a class="btn btn-block" href="payment.php?id=<?= (int)$booking['id'] ?>">Pay with M-Pesa</a><?php endif; ?></section></div>
<section class="table-card account-section"><div class="table-card-head"><h2>Payments</h2></div><div class="table-responsive"><table><thead><tr><th>Date</th><th>Method</th><th>Amount</th><th>Receipt</th><th>Status</th></tr></thead><tbody><?php if (!$payments): ?><tr><td colspan="5">No payments recorded.</td></tr><?php endif; ?><?php foreach ($payments as $payment): ?><tr><td><?= e(date('d M Y H:i', strtotime($payment['created_at']))) ?></td><td><?= e($payment['payment_method']) ?></td><td><?= money($payment['amount']) ?></td><td><?= e($payment['mpesa_receipt'] ?: $payment['reference_no']) ?></td><td><?= e($payment['status']) ?></td></tr><?php endforeach; ?></tbody></table></div></section>
<section class="table-card account-section"><div class="table-card-head"><h2>Assigned event team</h2></div><div class="table-responsive"><table><thead><tr><th>Staff member</th><th>Role</th><th>Assignment</th><th>Reporting time</th></tr></thead><tbody><?php if (!$assignments): ?><tr><td colspan="4">Staff assignments have not been published yet.</td></tr><?php endif; ?><?php foreach ($assignments as $assignment): ?><tr><td><?= e($assignment['full_name']) ?></td><td><?= e($assignment['role']) ?></td><td><?= e($assignment['assignment_role']) ?></td><td><?= e(date('d M Y H:i', strtotime($assignment['reporting_time']))) ?></td></tr><?php endforeach; ?></tbody></table></div></section>
<?php require '_footer.php'; ?>
