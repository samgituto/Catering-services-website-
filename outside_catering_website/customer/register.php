<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/Mailer.php';

if (is_customer()) redirect('customer/dashboard.php');
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['full_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['password_confirmation'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !normalize_kenyan_phone($phone)) {
        $error = 'Enter a valid name, email address and Kenyan phone number.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must contain at least 8 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $check = $pdo->prepare('SELECT id FROM customers WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = 'An account with that email already exists.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO customers (full_name, email, phone, password_hash) VALUES (?, ?, ?, ?)');
            $stmt->execute([$name, $email, normalize_kenyan_phone($phone), password_hash($password, PASSWORD_DEFAULT)]);
            $id = (int)$pdo->lastInsertId();
            $_SESSION['customer_id'] = $id;
            $_SESSION['customer_name'] = $name;
            audit($pdo, 'register', 'customers', $id);
            Mailer::send($email, 'Welcome to ' . APP_NAME, Mailer::template('Welcome, ' . $name, '<p>Your customer account has been created. You can now track quotations, bookings and payments online.</p>', 'Open dashboard', url('customer/dashboard.php')));
            redirect('customer/dashboard.php');
        }
    }
}
$pageTitle = 'Create Customer Account';
require '../includes/header.php';
?>
<section class="section auth-section"><div class="container auth-card"><h1>Create customer account</h1><p>Track your quotation requests, bookings and M-Pesa payments.</p><?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Full name<input name="full_name" required value="<?= e($_POST['full_name'] ?? '') ?>"></label><label>Email address<input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label><label>Phone number<input type="tel" name="phone" required placeholder="07XXXXXXXX" value="<?= e($_POST['phone'] ?? '') ?>"></label><div class="form-grid two"><label>Password<input type="password" name="password" required minlength="8"></label><label>Confirm password<input type="password" name="password_confirmation" required minlength="8"></label></div><button class="btn btn-block" type="submit">Create Account</button></form><p>Already registered? <a class="text-link" href="<?= e(url('customer/login.php')) ?>">Sign in</a></p></div></section>
<?php require '../includes/footer.php'; ?>
