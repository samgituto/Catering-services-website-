<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_customer();
$stmt = $pdo->prepare('SELECT * FROM quote_requests WHERE customer_id = ? ORDER BY created_at DESC');
$stmt->execute([current_customer_id()]); $quotes = $stmt->fetchAll();
$customerPageTitle = 'My Quotes'; require '_header.php';
?>
<div class="admin-page-heading"><div><h1>My Quotes</h1><p>Quotation requests submitted using your account email.</p></div><a class="btn" href="<?= e(url('quote.php')) ?>">New Quote</a></div>
<div class="table-card"><div class="table-responsive"><table><thead><tr><th>Reference</th><th>Event</th><th>Date</th><th>Guests</th><th>Budget</th><th>Status</th></tr></thead><tbody><?php if (!$quotes): ?><tr><td colspan="6">No quotation requests found.</td></tr><?php endif; ?><?php foreach ($quotes as $quote): ?><tr><td><?= e($quote['reference_no']) ?></td><td><?= e($quote['event_type']) ?></td><td><?= e(date('d M Y', strtotime($quote['event_date']))) ?></td><td><?= (int)$quote['guest_count'] ?></td><td><?= money($quote['budget']) ?></td><td><span class="status status-<?= strtolower(str_replace(' ', '-', $quote['status'])) ?>"><?= e($quote['status']) ?></span></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php require '_footer.php'; ?>
