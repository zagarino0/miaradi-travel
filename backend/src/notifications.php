<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';

/** Best-effort alerts; database persistence must not depend on external providers. */
function miaradi_notify_admin(string $kind, int $id, string $subject, string $body, string $replyTo = ''): void
{
    $to = app_env('MIARADI_NOTIFY_EMAIL', 'contact.miaradi@gmail.com') ?: 'contact.miaradi@gmail.com';
    $from = app_env('MAIL_FROM') ?: app_env('MIARADI_CONTACT_FROM');
    if (filter_var($to, FILTER_VALIDATE_EMAIL) && $from && filter_var($from, FILTER_VALIDATE_EMAIL)) {
        $headers = "From: {$from}\r\nContent-Type: text/plain; charset=UTF-8";
        if ($replyTo !== '' && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) $headers .= "\r\nReply-To: {$replyTo}";
        if (!@mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers)) {
            error_log("[miaradi-notifications] Email delivery failed for {$kind} #{$id}");
        }
    } else {
        error_log("[miaradi-notifications] Email not configured for {$kind} #{$id}");
    }

    $token = app_env('WHATSAPP_CLOUD_API_TOKEN');
    $phoneNumberId = app_env('WHATSAPP_CLOUD_PHONE_NUMBER_ID');
    $recipient = preg_replace('/[^0-9]/', '', app_env('MIARADI_NOTIFY_WHATSAPP', '261345740491') ?: '261345740491');
    if (!$token || !$phoneNumberId || !$recipient || !function_exists('curl_init')) {
        error_log("[miaradi-notifications] WhatsApp not configured; {$kind} #{$id} remains stored.");
        return;
    }
    $version = app_env('WHATSAPP_CLOUD_API_VERSION', 'v21.0') ?: 'v21.0';
    $payload = json_encode([
        'messaging_product' => 'whatsapp', 'to' => $recipient, 'type' => 'text',
        'text' => ['preview_url' => false, 'body' => mb_substr($subject . "\n\n" . $body, 0, 3500)],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if (!is_string($payload)) return;
    $ch = curl_init('https://graph.facebook.com/' . rawurlencode($version) . '/' . rawurlencode($phoneNumberId) . '/messages');
    curl_setopt_array($ch, [
        CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 5, CURLOPT_TIMEOUT => 10,
        CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $token, 'Content-Type: application/json'],
        CURLOPT_POSTFIELDS => $payload,
    ]);
    $response = curl_exec($ch); $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE); $error = curl_error($ch); curl_close($ch);
    if ($response === false || $status < 200 || $status >= 300) {
        error_log("[miaradi-notifications] WhatsApp delivery failed for {$kind} #{$id}; HTTP {$status}; {$error}");
    }
}
