<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Invalid form token. Refresh the page and try again.');
    }
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $value;
}

function redirect(string $path): never
{
    $target = preg_match('#^https?://#i', $path) ? $path : url($path);
    header("Location: {$target}");
    exit;
}

function is_admin(): bool
{
    return !empty($_SESSION['admin_id']);
}

function require_admin(): void
{
    if (!is_admin()) {
        redirect('admin/login.php');
    }
}

function is_customer(): bool
{
    return !empty($_SESSION['customer_id']);
}

function require_customer(): void
{
    if (!is_customer()) {
        flash('error', 'Please sign in to access your account.');
        redirect('customer/login.php');
    }
}

function current_customer_id(): ?int
{
    return is_customer() ? (int)$_SESSION['customer_id'] : null;
}

function normalize_kenyan_phone(string $phone): ?string
{
    $digits = preg_replace('/\D+/', '', $phone);
    if (str_starts_with($digits, '0') && strlen($digits) === 10) {
        $digits = '254' . substr($digits, 1);
    } elseif (str_starts_with($digits, '7') && strlen($digits) === 9) {
        $digits = '254' . $digits;
    } elseif (str_starts_with($digits, '1') && strlen($digits) === 9) {
        $digits = '254' . $digits;
    }
    return preg_match('/^254[17]\d{8}$/', $digits) ? $digits : null;
}

function money(float|int|string|null $amount): string
{
    return $amount === null ? '—' : 'KSh ' . number_format((float)$amount, 2);
}

function booking_balance(array $booking): float
{
    return max(0, (float)$booking['total_amount'] - (float)$booking['amount_paid']);
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim((string)$text, '-') ?: bin2hex(random_bytes(4));
}

function audit(PDO $pdo, string $action, string $entity, ?int $entityId = null, ?string $details = null): void
{
    $adminId = is_admin() ? (int)$_SESSION['admin_id'] : null;
    $customerId = is_customer() ? (int)$_SESSION['customer_id'] : null;
    $stmt = $pdo->prepare('INSERT INTO audit_logs (admin_id, customer_id, action, entity, entity_id, details, ip_address) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$adminId, $customerId, $action, $entity, $entityId, $details, $_SERVER['REMOTE_ADDR'] ?? null]);
}
