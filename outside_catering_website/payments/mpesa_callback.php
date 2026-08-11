<?php
declare(strict_types=1);
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/Mailer.php';

header('Content-Type: application/json');
$raw = file_get_contents('php://input') ?: '{}';
$storage = __DIR__ . '/../storage';
if (!is_dir($storage)) mkdir($storage, 0775, true);
file_put_contents($storage . '/mpesa_callbacks.log', date('c') . ' ' . $raw . PHP_EOL, FILE_APPEND | LOCK_EX);

$data = json_decode($raw, true);
$callback = $data['Body']['stkCallback'] ?? null;
if (!$callback) {
    http_response_code(400);
    echo json_encode(['ResultCode' => 1, 'ResultDesc' => 'Invalid callback']);
    exit;
}

$checkout = (string)($callback['CheckoutRequestID'] ?? '');
$resultCode = (int)($callback['ResultCode'] ?? 1);
$resultDesc = (string)($callback['ResultDesc'] ?? '');
$metadata = [];
foreach (($callback['CallbackMetadata']['Item'] ?? []) as $item) {
    if (isset($item['Name'])) $metadata[$item['Name']] = $item['Value'] ?? null;
}

$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare('SELECT p.*, b.booking_reference, c.email, c.full_name FROM payments p JOIN bookings b ON b.id = p.booking_id JOIN customers c ON c.id = p.customer_id WHERE p.checkout_request_id = ? LIMIT 1 FOR UPDATE');
    $stmt->execute([$checkout]);
    $payment = $stmt->fetch();

    if (!$payment) {
        $pdo->commit();
        echo json_encode(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
        exit;
    }

    // Safaricom may retry callbacks. Do not add the amount twice.
    if ($payment['status'] === 'Completed') {
        $pdo->commit();
        echo json_encode(['ResultCode' => 0, 'ResultDesc' => 'Already processed']);
        exit;
    }

    if ($resultCode === 0) {
        $amount = (float)($metadata['Amount'] ?? $payment['amount']);
        $receipt = (string)($metadata['MpesaReceiptNumber'] ?? '');
        $transactionDate = (string)($metadata['TransactionDate'] ?? date('YmdHis'));
        $pdo->prepare("UPDATE payments SET status='Completed', amount=?, mpesa_receipt=?, transaction_date=?, result_code=0, response_description=?, raw_callback=? WHERE id=?")
            ->execute([$amount, $receipt, $transactionDate, $resultDesc, $raw, $payment['id']]);
        $pdo->prepare('UPDATE bookings SET amount_paid = LEAST(total_amount, amount_paid + ?) WHERE id = ?')
            ->execute([$amount, $payment['booking_id']]);
        audit($pdo, 'mpesa_completed', 'payments', (int)$payment['id'], $receipt);
    } else {
        $pdo->prepare("UPDATE payments SET status='Failed', result_code=?, response_description=?, raw_callback=? WHERE id=?")
            ->execute([$resultCode, $resultDesc, $raw, $payment['id']]);
        audit($pdo, 'mpesa_failed', 'payments', (int)$payment['id'], $resultDesc);
    }
    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['ResultCode' => 1, 'ResultDesc' => 'Processing failed']);
    exit;
}

if ($resultCode === 0) {
    Mailer::send(
        $payment['email'],
        'M-Pesa payment received',
        Mailer::template(
            'Payment received',
            '<p>Thank you, '.e($payment['full_name']).'. We received your M-Pesa payment for booking <strong>'.e($payment['booking_reference']).'</strong>.</p><p>Receipt: <strong>'.e((string)($metadata['MpesaReceiptNumber'] ?? '')).'</strong></p>',
            'View booking',
            url('customer/booking_view.php?id='.$payment['booking_id'])
        )
    );
}

echo json_encode(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
