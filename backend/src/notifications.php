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

    // WhatsApp Cloud API (Meta). Best-effort only: never interrupt database persistence or email.
    // Required private config: META_WHATSAPP_ACCESS_TOKEN, META_WHATSAPP_PHONE_NUMBER_ID,
    // META_WHATSAPP_TEMPLATE_NAME, META_WHATSAPP_TEMPLATE_LANGUAGE; optional META_GRAPH_API_VERSION.
    $accessToken = trim(app_env('META_WHATSAPP_ACCESS_TOKEN', '') ?: '');
    $phoneNumberId = trim(app_env('META_WHATSAPP_PHONE_NUMBER_ID', '') ?: '');
    $templateName = trim(app_env('META_WHATSAPP_TEMPLATE_NAME', '') ?: '');
    $templateLanguage = trim(app_env('META_WHATSAPP_TEMPLATE_LANGUAGE', 'fr') ?: 'fr');
    $graphVersion = trim(app_env('META_GRAPH_API_VERSION', 'v27.0') ?: 'v27.0');
    $recipient = miaradi_notification_whatsapp_recipient();

    if (
        $accessToken === '' ||
        $phoneNumberId === '' ||
        $templateName === '' ||
        $templateLanguage === '' ||
        !preg_match('/^v[0-9]+\\.[0-9]+$/', $graphVersion) ||
        !preg_match('/^[0-9]+$/', $phoneNumberId) ||
        !$recipient ||
        !function_exists('curl_init')
    ) {
        error_log("[miaradi-notifications] Meta WhatsApp Cloud API not configured (token, phone number ID, approved template, language, recipient or cURL missing); {$kind} #{$id} remains stored.");
        return;
    }

    // Use an approved template so admin alerts can be sent outside the 24-hour service window.
    // Configure a template with no variables for this initial integration.
    $payload = json_encode([
        'messaging_product' => 'whatsapp',
        'recipient_type' => 'individual',
        'to' => $recipient,
        'type' => 'template',
        'template' => [
            'name' => $templateName,
            'language' => ['code' => $templateLanguage],
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    if (!is_string($payload)) {
        error_log("[miaradi-notifications] Could not encode Meta WhatsApp payload for {$kind} #{$id}");
        return;
    }

    $url = "https://graph.facebook.com/{$graphVersion}/{$phoneNumberId}/messages";
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json',
            'Accept: application/json',
        ],
        CURLOPT_POSTFIELDS => $payload,
    ]);
    $response = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($response === false || $status < 200 || $status >= 300) {
        // Never expose the provider response to public visitors; retain a short server-side diagnostic.
        $responseSummary = is_string($response) ? substr($response, 0, 500) : '';
        error_log("[miaradi-notifications] Meta WhatsApp failed for {$kind} #{$id}; HTTP {$status}; cURL: {$error}; response: {$responseSummary}");
    } else {
        error_log("[miaradi-notifications] Meta WhatsApp request accepted for {$kind} #{$id}; HTTP {$status}");
    }
}
