<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/MpesaService.php';
require_customer();
$id = (int)($_GET['id'] ?? $_POST['booking_id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM bookings WHERE id = ? AND customer_id = ?'); $stmt->execute([$id, current_customer_id()]); $booking = $stmt->fetch();
if (!$booking) { http_response_code(404); exit('Booking not found.'); }
$balance = booking_balance($booking); $error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $amount = (float)($_POST['amount'] ?? 0); $phone = trim($_POST['phone'] ?? '');
    if ($amount < 1 || $amount > $balance) $error = 'Payment amount must be between KSh 1 and the outstanding balance.';
    else {
        $reference = 'PAY-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $stmt = $pdo->prepare("INSERT INTO payments (booking_id, customer_id, reference_no, payment_method, amount, phone, status) VALUES (?, ?, ?, 'M-Pesa', ?, ?, 'Pending')");
        $stmt->execute([$id, current_customer_id(), $reference, $amount, normalize_kenyan_phone($phone) ?: $phone]);
        $paymentId = (int)$pdo->lastInsertId();
        $mpesa = new MpesaService(); $result = $mpesa->stkPush($phone, $amount, $booking['booking_reference'], 'Catering payment');
        if ($result['ok']) {
            $data = $result['data'];
            $update = $pdo->prepare('UPDATE payments SET merchant_request_id = ?, checkout_request_id = ?, response_description = ? WHERE id = ?');
            $update->execute([$data['MerchantRequestID'] ?? null, $data['CheckoutRequestID'] ?? null, $data['ResponseDescription'] ?? null, $paymentId]);
            audit($pdo, 'initiate_mpesa', 'payments', $paymentId, json_encode($data));
            flash('success', 'M-Pesa prompt sent. Complete the payment on your phone; the status will update after the callback.');
            redirect('customer/booking_view.php?id=' . $id);
        }
        $pdo->prepare("UPDATE payments SET status = 'Failed', response_description = ? WHERE id = ?")->execute([$result['message'], $paymentId]);
        $error = $result['message'];
    }
}
$customerPageTitle = 'M-Pesa Payment'; require '_header.php';
?>
<div class="admin-page-heading"><div><h1>Pay with M-Pesa</h1><p><?= e($booking['booking_reference']) ?> · Balance <?= money($balance) ?></p></div></div><?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?><form class="form-card payment-card" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="booking_id" value="<?= (int)$id ?>"><label>M-Pesa phone number<input type="tel" name="phone" required value="<?= e($_POST['phone'] ?? '') ?>" placeholder="07XXXXXXXX"></label><label>Amount<input type="number" name="amount" required min="1" max="<?= e((string)$balance) ?>" step="1" value="<?= e($_POST['amount'] ?? (string)$balance) ?>"></label><button class="btn btn-block" type="submit">Send M-Pesa Prompt</button><p class="form-note">For local sandbox testing, expose this website through an HTTPS tunnel and update MPESA_CALLBACK_URL in config/app.php.</p></form>
<?php require '_footer.php'; ?>
