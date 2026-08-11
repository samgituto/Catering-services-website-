<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
if (is_customer()) redirect('customer/dashboard.php');
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM customers WHERE email = ? AND status = 'Active' LIMIT 1");
    $stmt->execute([$email]);
    $customer = $stmt->fetch();
    if ($customer && password_verify($password, $customer['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['customer_id'] = (int)$customer['id'];
        $_SESSION['customer_name'] = $customer['full_name'];
        audit($pdo, 'login', 'customers', (int)$customer['id']);
        redirect('customer/dashboard.php');
    }
    $error = 'Invalid login details or inactive account.';
}
$pageTitle = 'Customer Login';
require '../includes/header.php';
?>
<section class="section auth-section"><div class="container auth-card"><h1>Customer login</h1><p>Access your quotations, bookings and payment history.</p><?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Email address<input type="email" name="email" required></label><label>Password<input type="password" name="password" required></label><button class="btn btn-block" type="submit">Sign In</button></form><p>New customer? <a class="text-link" href="<?= e(url('customer/register.php')) ?>">Create an account</a></p></div></section>
<?php require '../includes/footer.php'; ?>
