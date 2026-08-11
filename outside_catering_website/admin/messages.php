<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($action === 'mark_read') {
        $pdo->prepare("UPDATE contact_messages SET status = 'Read' WHERE id = ?")->execute([$id]);
        audit($pdo, 'mark_read', 'contact_messages', $id);
        flash('success', 'Message marked as read.');
    } elseif ($action === 'delete') {
        $pdo->prepare('DELETE FROM contact_messages WHERE id = ?')->execute([$id]);
        audit($pdo, 'delete', 'contact_messages', $id);
        flash('success', 'Message deleted.');
    }
    redirect('admin/messages.php');
}

$messages = $pdo->query('SELECT * FROM contact_messages ORDER BY created_at DESC')->fetchAll();
$adminPageTitle = 'Messages';
require '_header.php';
?>
<div class="admin-page-heading"><div><h1>Contact Messages</h1><p>Messages submitted through the public contact form.</p></div></div>
<div class="message-list">
<?php if (!$messages): ?><div class="detail-card"><p>No messages found.</p></div><?php endif; ?>
<?php foreach ($messages as $message): ?>
<article class="message-card">
    <div class="message-meta"><div><strong><?= e($message['full_name']) ?></strong><span><?= e($message['email']) ?> · <?= e($message['phone']) ?></span></div><span class="status status-<?= strtolower($message['status']) ?>"><?= e($message['status']) ?></span></div>
    <h2 class="h3"><?= e($message['subject']) ?></h2><p><?= nl2br(e($message['message'])) ?></p>
    <div class="message-actions"><small><?= e(date('d M Y, H:i', strtotime($message['created_at']))) ?></small><div class="row-actions">
        <?php if ($message['status'] === 'New'): ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$message['id'] ?>"><input type="hidden" name="action" value="mark_read"><button class="link-button">Mark as read</button></form><?php endif; ?>
        <form method="post" onsubmit="return confirm('Delete this message?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$message['id'] ?>"><input type="hidden" name="action" value="delete"><button class="link-button danger">Delete</button></form>
    </div></div>
</article>
<?php endforeach; ?>
</div>
<?php require '_footer.php'; ?>
