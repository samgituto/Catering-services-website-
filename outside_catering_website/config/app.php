<?php
declare(strict_types=1);

const APP_NAME = 'Savanna Feast Catering';
const APP_URL = 'http://localhost/outside_catering_website';
const APP_TIMEZONE = 'Africa/Nairobi';

date_default_timezone_set(APP_TIMEZONE);

// Company contact details
const COMPANY_EMAIL = 'hello@savannafeast.co.ke';
const COMPANY_PHONE = '+254700000000';
const COMPANY_LOCATION = 'Nairobi, Kenya';

// Email configuration. The application always logs email previews to storage/mail.log.
// Set MAIL_ENABLED to true only after your server can send PHP mail or SMTP mail.
const MAIL_ENABLED = false;
const MAIL_FROM_ADDRESS = 'no-reply@savannafeast.co.ke';
const MAIL_FROM_NAME = APP_NAME;
const ADMIN_NOTIFICATION_EMAIL = 'admin@savannafeast.co.ke';

// Safaricom Daraja / M-Pesa Express configuration.
// Create a sandbox app at the Daraja portal and copy your credentials here.
const MPESA_ENVIRONMENT = 'sandbox'; // sandbox or production
const MPESA_CONSUMER_KEY = '';
const MPESA_CONSUMER_SECRET = '';
const MPESA_SHORTCODE = '174379';
const MPESA_PASSKEY = '';
const MPESA_TRANSACTION_TYPE = 'CustomerPayBillOnline';
const MPESA_CALLBACK_URL = APP_URL . '/payments/mpesa_callback.php';

function url(string $path = ''): string
{
    return rtrim(APP_URL, '/') . '/' . ltrim($path, '/');
}
