<?php
require_once '../includes/functions.php';
unset($_SESSION['customer_id'], $_SESSION['customer_name']);
redirect('customer/login.php');
