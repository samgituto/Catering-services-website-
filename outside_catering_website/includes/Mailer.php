<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

final class Mailer
{
    public static function send(string $to, string $subject, string $html): bool
    {
        $storage = __DIR__ . '/../storage';
        if (!is_dir($storage)) {
            mkdir($storage, 0775, true);
        }

        $entry = "\n================ " . date('c') . " ================\n";
        $entry .= "TO: {$to}\nSUBJECT: {$subject}\n{$html}\n";
        file_put_contents($storage . '/mail.log', $entry, FILE_APPEND | LOCK_EX);

        if (!MAIL_ENABLED) {
            return true;
        }

        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            'From: ' . MAIL_FROM_NAME . ' <' . MAIL_FROM_ADDRESS . '>',
            'Reply-To: ' . COMPANY_EMAIL,
        ];

        return mail($to, $subject, $html, implode("\r\n", $headers));
    }

    public static function template(string $heading, string $message, ?string $buttonText = null, ?string $buttonUrl = null): string
    {
        $button = '';
        if ($buttonText && $buttonUrl) {
            $button = '<p><a style="display:inline-block;padding:12px 20px;background:#1f5b42;color:#fff;text-decoration:none;border-radius:999px" href="' . e($buttonUrl) . '">' . e($buttonText) . '</a></p>';
        }
        return '<div style="font-family:Arial,sans-serif;line-height:1.6;color:#1d2a24;max-width:640px;margin:auto">'
            . '<h1 style="color:#1f5b42">' . e($heading) . '</h1>'
            . '<div>' . $message . '</div>' . $button
            . '<hr style="border:0;border-top:1px solid #ddd;margin:28px 0">'
            . '<p style="color:#66736d">' . e(APP_NAME) . '<br>' . e(COMPANY_PHONE) . '<br>' . e(COMPANY_EMAIL) . '</p></div>';
    }
}
