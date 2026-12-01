<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';

try {
    $pdo = database_connection();
    $stmt = $pdo->prepare("SELECT setting_value FROM miaradi_site_settings WHERE setting_key = 'whatsapp' LIMIT 1");
    $stmt->execute();
    $number = preg_replace('/[^0-9]/', '', (string) ($stmt->fetchColumn() ?: ''));
    if (strlen($number) < 8 || strlen($number) > 15) {
        header('Location: ../../../contact.html', true, 302);
        exit;
    }
    $message = 'Bonjour MIARADI-TRAVEL, je souhaite obtenir des informations sur vos voyages à Madagascar.';
    header('Cache-Control: no-store');
    header('Location: https://wa.me/' . $number . '?text=' . rawurlencode($message), true, 302);
    exit;
} catch (Throwable $exception) {
    error_log('[miaradi-whatsapp-redirect] ' . $exception->getMessage());
    header('Location: ../../../contact.html', true, 302);
    exit;
}
