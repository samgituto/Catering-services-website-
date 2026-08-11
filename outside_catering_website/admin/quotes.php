<?php
require_once '../config/database.php';
$adminPageTitle = 'Quote Requests';
require '_header.php';

$status = trim($_GET['status'] ?? '');
if ($status !== '') {
    $stmt = $pdo->prepare("SELECT * FROM quote_requests WHERE status = ? ORDER BY created_at DESC");
    $stmt->execute([$status]);
    $quotes = $stmt->fetchAll();
} else {
    $quotes = $pdo->query("SELECT * FROM quote_requests ORDER BY created_at DESC")->fetchAll();
}
?>
<div class="admin-page-heading">
    <div><h1>Quote Requests</h1><p>Review catering requirements and update each request.</p></div>
</div>

<div class="filter-bar admin-filter">
    <a class="<?= $status === '' ? 'active' : '' ?>" href="quotes.php">All</a>
    <?php foreach (['Pending', 'Contacted', 'Quoted', 'Confirmed', 'Completed', 'Cancelled'] as $option): ?>
        <a class="<?= $status === $option ? 'active' : '' ?>" href="quotes.php?status=<?= urlencode($option) ?>"><?= e($option) ?></a>
    <?php endforeach; ?>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table>
            <thead><tr><th>Reference</th><th>Customer</th><th>Phone</th><th>Event</th><th>Date</th><th>Guests</th><th>Budget</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($quotes as $quote): ?>
                <tr>
                    <td><a href="quote_view.php?id=<?= (int)$quote['id'] ?>"><?= e($quote['reference_no']) ?></a></td>
                    <td><?= e($quote['full_name']) ?></td>
                    <td><?= e($quote['phone']) ?></td>
                    <td><?= e($quote['event_type']) ?></td>
                    <td><?= e(date('d M Y', strtotime($quote['event_date']))) ?></td>
                    <td><?= (int)$quote['guest_count'] ?></td>
                    <td><?= $quote['budget'] !== null ? 'KSh ' . number_format((float)$quote['budget']) : '—' ?></td>
                    <td><span class="status status-<?= strtolower(str_replace(' ', '-', $quote['status'])) ?>"><?= e($quote['status']) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require '_footer.php'; ?>
