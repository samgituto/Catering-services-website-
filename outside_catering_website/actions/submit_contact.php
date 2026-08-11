<?php
declare(strict_types=1);
require_once '../config/database.php';require_once '../includes/functions.php';require_once '../includes/Mailer.php';
if($_SERVER['REQUEST_METHOD']!=='POST')redirect('contact.php');verify_csrf();
$fullName=trim($_POST['full_name']??'');$phone=trim($_POST['phone']??'');$email=trim($_POST['email']??'');$subject=trim($_POST['subject']??'');$message=trim($_POST['message']??'');
if($fullName===''||$phone===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||$subject===''||$message===''){flash('error','Please complete all fields using a valid email address.');redirect('contact.php');}
$stmt=$pdo->prepare('INSERT INTO contact_messages (full_name,phone,email,subject,message) VALUES (?,?,?,?,?)');$stmt->execute([$fullName,$phone,$email,$subject,$message]);$id=(int)$pdo->lastInsertId();audit($pdo,'create','contact_messages',$id);
Mailer::send(ADMIN_NOTIFICATION_EMAIL,'New website message: '.$subject,Mailer::template('New contact message','<p><strong>From:</strong> '.e($fullName).' ('.e($email).', '.e($phone).')</p><p>'.nl2br(e($message)).'</p>','Open admin messages',url('admin/messages.php')));
Mailer::send($email,'We received your message',Mailer::template('Thank you for contacting us','<p>Hello '.e($fullName).', we received your message and will respond using your preferred contact details.</p>'));
flash('success','Thank you. Your message has been received.');redirect('contact.php');
