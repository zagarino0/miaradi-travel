<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';

/** Resolve the notification WhatsApp destination from admin settings, with local config as fallback. */
function miaradi_notification_whatsapp_recipient(): string
{
    try {
        $pdo = database_connection();
        $stmt = $pdo->prepare('SELECT setting_value FROM miaradi_site_settings WHERE setting_key = :key LIMIT 1');
        $stmt->execute(['key' => 'whatsapp']);
        $configured = $stmt->fetchColumn();
        if (is_string($configured) && trim($configured) !== '') {
            $digits = preg_replace('/[^0-9]/', '', $configured) ?: '';
            if (strlen($digits) >= 8 && strlen($digits) <= 15) {
                return $digits;
            }
            error_log('[miaradi-notifications] Invalid WhatsApp number in admin site settings; using local configuration fallback.');
        }
    } catch (Throwable $exception) {
        // Keep notifications best-effort if settings have not been migrated or the database is unavailable.
        error_log('[miaradi-notifications] Could not read admin WhatsApp setting: ' . $exception->getMessage());
    }

    $fallback = preg_replace('/[^0-9]/', '', app_env('MIARADI_NOTIFY_WHATSAPP', '261345740491') ?: '261345740491') ?: '';
    return (strlen($fallback) >= 8 && strlen($fallback) <= 15) ? $fallback : '';
}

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

    // WhatsApp notifications are sent through the Brevo transactional WhatsApp API.
    // Configure BREVO_API_KEY, BREVO_WHATSAPP_SENDER_NUMBER and
    // BREVO_WHATSAPP_TEMPLATE_ID in the private local configuration.
    $apiKey = app_env('BREVO_API_KEY');
    $senderNumber = preg_replace('/[^0-9]/', '', app_env('BREVO_WHATSAPP_SENDER_NUMBER', '') ?: '') ?: '';
    $templateId = filter_var(app_env('BREVO_WHATSAPP_TEMPLATE_ID'), FILTER_VALIDATE_INT);
    $recipient = miaradi_notification_whatsapp_recipient();
    if (!$apiKey || !$senderNumber || !$templateId || !$recipient || !function_exists('curl_init')) {
        error_log("[miaradi-notifications] Brevo WhatsApp not configured (API key, sender number, approved template ID or recipient missing); {$kind} #{$id} remains stored.");
        return;
    }

    // Brevo requires a template for the first transactional WhatsApp message.
    // Use a simple approved template without variables; the admin can open the
    // back office to read the full request details.
    $payload = json_encode([
        'contactNumbers' => [$recipient],
        'senderNumber' => $senderNumber,
        'templateId' => $templateId,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if (!is_string($payload)) {
        error_log("[miaradi-notifications] Could not encode Brevo WhatsApp payload for {$kind} #{$id}");
        return;
    }

    $ch = curl_init('https://api.brevo.com/v3/whatsapp/sendMessage');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_HTTPHEADER => [
            'accept: application/json',
            'api-key: ' . $apiKey,
            'content-type: application/json',
        ],
        CURLOPT_POSTFIELDS => $payload,
    ]);
    $response = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($response === false || $status < 200 || $status >= 300) {
        // Keep response details out of public responses; log them for diagnosis.
        $responseSummary = is_string($response) ? mb_substr($response, 0, 500) : '';
        error_log("[miaradi-notifications] Brevo WhatsApp failed for {$kind} #{$id}; HTTP {$status}; cURL: {$error}; response: {$responseSummary}");
    } else {
        error_log("[miaradi-notifications] Brevo WhatsApp request accepted for {$kind} #{$id}; HTTP {$status}");
    }
}
