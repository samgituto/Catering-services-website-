<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/Mailer.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM quote_requests WHERE id = ?');
$stmt->execute([$id]);
$quote = $stmt->fetch();
if (!$quote) { http_response_code(404); exit('Quote request not found.'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? 'update';

    if ($action === 'update') {
        $status = trim($_POST['status'] ?? 'Pending');
        $adminNotes = trim($_POST['admin_notes'] ?? '');
        $allowed = ['Pending','Contacted','Quoted','Confirmed','Completed','Cancelled'];
        if (in_array($status, $allowed, true)) {
            $pdo->prepare('UPDATE quote_requests SET status = ?, admin_notes = ? WHERE id = ?')->execute([$status,$adminNotes,$id]);
            audit($pdo,'update','quote_requests',$id,$status);
            Mailer::send($quote['email'],'Quotation update: '.$quote['reference_no'],Mailer::template('Quotation updated','<p>Your quotation request <strong>'.e($quote['reference_no']).'</strong> is now marked <strong>'.e($status).'</strong>.</p>'));
            flash('success','Quote updated and email notification logged.');
        }
    }

    if ($action === 'create_booking') {
        $total = (float)($_POST['total_amount'] ?? 0);
        $dueDate = $_POST['payment_due_date'] ?: null;
        if ($total <= 0) {
            flash('error','Enter a valid booking total.');
        } else {
            $pdo->beginTransaction();
            try {
                $customerId = $quote['customer_id'] ? (int)$quote['customer_id'] : null;
                $inviteToken = null;
                if (!$customerId) {
                    $find = $pdo->prepare('SELECT id,status FROM customers WHERE email = ? LIMIT 1');
                    $find->execute([$quote['email']]);
                    $existing = $find->fetch();
                    if ($existing) {
                        $customerId = (int)$existing['id'];
                    } else {
                        $inviteToken = bin2hex(random_bytes(32));
                        $temporaryHash = password_hash(bin2hex(random_bytes(24)), PASSWORD_DEFAULT);
                        $insert = $pdo->prepare("INSERT INTO customers (full_name,email,phone,password_hash,status,password_setup_token,token_expires_at) VALUES (?,?,?,?,'Invited',?,DATE_ADD(NOW(),INTERVAL 7 DAY))");
                        $insert->execute([$quote['full_name'],strtolower($quote['email']),$quote['phone'],$temporaryHash,$inviteToken]);
                        $customerId = (int)$pdo->lastInsertId();
                    }
                }

                $bookingReference = 'BK-'.date('ymd').'-'.strtoupper(bin2hex(random_bytes(3)));
                $insert = $pdo->prepare('INSERT INTO bookings (quote_request_id,customer_id,booking_reference,event_type,event_date,start_time,event_location,guest_count,package_name,total_amount,payment_due_date,status,notes) VALUES (?,?,?,?,?,?,?,?,?,?,?,\'Confirmed\',?)');
                $insert->execute([$id,$customerId,$bookingReference,$quote['event_type'],$quote['event_date'],$quote['start_time'],$quote['event_location'],$quote['guest_count'],$quote['package_name'],$total,$dueDate,$quote['admin_notes']]);
                $bookingId = (int)$pdo->lastInsertId();
                $pdo->prepare("UPDATE quote_requests SET customer_id = ?, status = 'Confirmed' WHERE id = ?")->execute([$customerId,$id]);
                $pdo->commit();
                audit($pdo,'create','bookings',$bookingId,$bookingReference);

                $message = '<p>Your catering booking <strong>'.e($bookingReference).'</strong> has been confirmed.</p><p>Total: <strong>'.money($total).'</strong></p>';
                $buttonText = 'View booking';
                $buttonUrl = url('customer/booking_view.php?id='.$bookingId);
                if ($inviteToken) {
                    $message .= '<p>A customer account was created for you. Use the button below to set your password within seven days.</p>';
                    $buttonText = 'Activate customer account';
                    $buttonUrl = url('customer/set_password.php?token='.$inviteToken);
                }
                Mailer::send($quote['email'],'Booking confirmed: '.$bookingReference,Mailer::template('Booking confirmed',$message,$buttonText,$buttonUrl));
                flash('success','Booking created and customer notification logged.');
                redirect('admin/booking_view.php?id='.$bookingId);
            } catch (Throwable $e) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                flash('error','Unable to create booking: '.$e->getMessage());
            }
        }
    }
    redirect('admin/quote_view.php?id='.$id);
}

$bookingStmt = $pdo->prepare('SELECT id,booking_reference FROM bookings WHERE quote_request_id = ? LIMIT 1');
$bookingStmt->execute([$id]);
$existingBooking = $bookingStmt->fetch();
$adminPageTitle = 'Quote '.$quote['reference_no'];
require '_header.php';
?>
<div class="admin-page-heading"><div><h1><?= e($quote['reference_no']) ?></h1><p>Submitted <?= e(date('d M Y, H:i',strtotime($quote['created_at']))) ?></p></div><a class="btn btn-sm" href="<?= e(url('admin/quotes.php')) ?>">Back to Quotes</a></div>
<div class="detail-grid">
<section class="detail-card"><h2>Customer</h2><dl><dt>Name</dt><dd><?= e($quote['full_name']) ?></dd><dt>Phone</dt><dd><a href="tel:<?= e($quote['phone']) ?>"><?= e($quote['phone']) ?></a></dd><dt>Email</dt><dd><a href="mailto:<?= e($quote['email']) ?>"><?= e($quote['email']) ?></a></dd><dt>Preferred contact</dt><dd><?= e($quote['preferred_contact']) ?></dd></dl></section>
<section class="detail-card"><h2>Event</h2><dl><dt>Type</dt><dd><?= e($quote['event_type']) ?></dd><dt>Date</dt><dd><?= e(date('d M Y',strtotime($quote['event_date']))) ?></dd><dt>Time</dt><dd><?= e(substr($quote['start_time'],0,5)) ?></dd><dt>Location</dt><dd><?= e($quote['event_location']) ?></dd><dt>Guests</dt><dd><?= (int)$quote['guest_count'] ?></dd></dl></section>
<section class="detail-card"><h2>Preferences</h2><dl><dt>Package</dt><dd><?= e($quote['package_name'] ?: 'Not selected') ?></dd><dt>Budget</dt><dd><?= money($quote['budget']) ?></dd><dt>Serving</dt><dd><?= e($quote['serving_style']) ?></dd><dt>Dietary</dt><dd><?= e($quote['dietary_requirements'] ?: 'None stated') ?></dd><dt>Extras</dt><dd><?= e($quote['extras'] ?: 'None stated') ?></dd><dt>Notes</dt><dd><?= nl2br(e($quote['notes'] ?: 'None')) ?></dd></dl></section>
<section class="detail-card"><h2>Update request</h2><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="update"><label>Status<select name="status"><?php foreach(['Pending','Contacted','Quoted','Confirmed','Completed','Cancelled'] as $option): ?><option value="<?= e($option) ?>" <?= $quote['status']===$option?'selected':'' ?>><?= e($option) ?></option><?php endforeach; ?></select></label><label>Admin notes<textarea name="admin_notes" rows="7"><?= e($quote['admin_notes']) ?></textarea></label><button class="btn btn-block">Save Changes</button></form></section>
</div>
<?php if ($existingBooking): ?>
<section class="detail-card account-section"><h2>Booking already created</h2><p>This quote is connected to booking <strong><?= e($existingBooking['booking_reference']) ?></strong>.</p><a class="btn" href="<?= e(url('admin/booking_view.php?id='.$existingBooking['id'])) ?>">Open Booking</a></section>
<?php else: ?>
<section class="detail-card account-section"><h2>Create confirmed booking</h2><p>This creates or links a customer account, opens a booking record and sends an account/booking email.</p><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="create_booking"><div class="form-grid two"><label>Total booking amount<input type="number" name="total_amount" min="1" step="0.01" required value="<?= e((string)($quote['budget'] ?? '')) ?>"></label><label>Payment due date<input type="date" name="payment_due_date"></label></div><button class="btn">Create Booking</button></form></section>
<?php endif; ?>
<?php require '_footer.php'; ?>
