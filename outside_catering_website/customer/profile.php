<?php
require_once '../config/database.php'; require_once '../includes/functions.php'; require_customer();
$id = current_customer_id();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(); $name = trim($_POST['full_name'] ?? ''); $phone = normalize_kenyan_phone($_POST['phone'] ?? ''); $address = trim($_POST['address'] ?? '');
    if ($name === '' || !$phone) flash('error', 'Enter a valid name and Kenyan phone number.');
    else { $pdo->prepare('UPDATE customers SET full_name = ?, phone = ?, address = ? WHERE id = ?')->execute([$name,$phone,$address,$id]); $_SESSION['customer_name']=$name; flash('success','Profile updated.'); audit($pdo,'update','customers',$id); }
    redirect('customer/profile.php');
}
$stmt=$pdo->prepare('SELECT * FROM customers WHERE id=?');$stmt->execute([$id]);$customer=$stmt->fetch();
$customerPageTitle='Profile';require '_header.php';
?>
<div class="admin-page-heading"><div><h1>My Profile</h1><p>Keep your contact details current for quotations and payments.</p></div></div><form class="form-card payment-card" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Full name<input name="full_name" required value="<?= e($customer['full_name']) ?>"></label><label>Email address<input value="<?= e($customer['email']) ?>" disabled></label><label>Phone number<input name="phone" required value="<?= e($customer['phone']) ?>"></label><label>Address<textarea name="address" rows="4"><?= e($customer['address']) ?></textarea></label><button class="btn btn-block">Save Profile</button></form>
<?php require '_footer.php'; ?>
