<?php
require_once '../includes/functions.php';require_admin();$logFile=__DIR__.'/../storage/mail.log';$log=is_file($logFile)?file_get_contents($logFile):'No email notifications have been generated yet.';$adminPageTitle='Email Log';require '_header.php';
?>
<div class="admin-page-heading"><div><h1>Email Notification Log</h1><p>When MAIL_ENABLED is false, every outgoing email is safely previewed here.</p></div></div><div class="detail-card"><pre class="log-viewer"><?= e($log) ?></pre></div>
<?php require '_footer.php'; ?>
