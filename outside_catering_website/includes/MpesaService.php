<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/functions.php';

final class MpesaService
{
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = MPESA_ENVIRONMENT === 'production'
            ? 'https://api.safaricom.co.ke'
            : 'https://sandbox.safaricom.co.ke';
    }

    public function isConfigured(): bool
    {
        return MPESA_CONSUMER_KEY !== '' && MPESA_CONSUMER_SECRET !== '' && MPESA_PASSKEY !== '';
    }

    public function stkPush(string $phone, float $amount, string $accountReference, string $description): array
    {
        if (!$this->isConfigured()) {
            return ['ok' => false, 'message' => 'M-Pesa is not configured. Add Daraja credentials in config/app.php.'];
        }

        $normalizedPhone = normalize_kenyan_phone($phone);
        if (!$normalizedPhone) {
            return ['ok' => false, 'message' => 'Enter a valid Kenyan Safaricom phone number.'];
        }

        $token = $this->accessToken();
        if (!$token['ok']) {
            return $token;
        }

        $timestamp = date('YmdHis');
        $password = base64_encode(MPESA_SHORTCODE . MPESA_PASSKEY . $timestamp);
        $payload = [
            'BusinessShortCode' => MPESA_SHORTCODE,
            'Password' => $password,
            'Timestamp' => $timestamp,
            'TransactionType' => MPESA_TRANSACTION_TYPE,
            'Amount' => max(1, (int)round($amount)),
            'PartyA' => $normalizedPhone,
            'PartyB' => MPESA_SHORTCODE,
            'PhoneNumber' => $normalizedPhone,
            'CallBackURL' => MPESA_CALLBACK_URL,
            'AccountReference' => substr($accountReference, 0, 12),
            'TransactionDesc' => substr($description, 0, 20),
        ];

        return $this->request(
            '/mpesa/stkpush/v1/processrequest',
            'POST',
            $payload,
            ['Authorization: Bearer ' . $token['token']]
        );
    }

    private function accessToken(): array
    {
        $credentials = base64_encode(MPESA_CONSUMER_KEY . ':' . MPESA_CONSUMER_SECRET);
        $result = $this->request('/oauth/v1/generate?grant_type=client_credentials', 'GET', null, ['Authorization: Basic ' . $credentials]);
        if (!$result['ok'] || empty($result['data']['access_token'])) {
            return ['ok' => false, 'message' => $result['message'] ?? 'Unable to generate M-Pesa access token.'];
        }
        return ['ok' => true, 'token' => $result['data']['access_token']];
    }

    private function request(string $path, string $method, ?array $payload, array $headers): array
    {
        $ch = curl_init($this->baseUrl . $path);
        $headers[] = 'Content-Type: application/json';
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        if ($payload !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        }

        $body = curl_exec($ch);
        $curlError = curl_error($ch);
        $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($body === false) {
            return ['ok' => false, 'message' => 'M-Pesa connection error: ' . $curlError];
        }

        $data = json_decode($body, true) ?: [];
        $success = $status >= 200 && $status < 300 && empty($data['errorCode']);
        return [
            'ok' => $success,
            'status' => $status,
            'data' => $data,
            'message' => $data['errorMessage'] ?? $data['ResponseDescription'] ?? ($success ? 'Request accepted.' : 'M-Pesa request failed.'),
        ];
    }
}
