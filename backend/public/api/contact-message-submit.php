<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/src/http.php';
require_once dirname(__DIR__, 2) . '/src/notifications.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
api_method('POST');

$input = api_read_json();
$name = api_clean_text($input['fullName'] ?? null, 180, true);
$email = api_clean_text($input['email'] ?? null, 254, true);
$message = api_clean_text($input['message'] ?? null, 10000, true);
$consent = $input['privacyConsent'] ?? false;

if ($name === '' || mb_strlen($name) < 2) {
    api_json(['error' => ['code' => 'invalid_name', 'message' => 'Veuillez saisir votre nom complet.']], 422);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    api_json(['error' => ['code' => 'invalid_email', 'message' => 'Veuillez saisir une adresse e-mail valide.']], 422);
}
if ($message === '' || mb_strlen($message) < 5) {
    api_json(['error' => ['code' => 'invalid_message', 'message' => 'Veuillez saisir un message de 5 caractères minimum.']], 422);
}
if ($consent !== true) {
    api_json(['error' => ['code' => 'consent_required', 'message' => 'Votre accord est nécessaire pour transmettre ce message.']], 422);
}

try {
    $pdo = database_connection();
    api_enforce_rate_limit(
        $pdo,
        'contact-message-submit',
        [(string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown'), $email],
        5,
        3600,
        3600
    );
    $statement = $pdo->prepare(
        'INSERT INTO miaradi_contact_messages (full_name, email, message, status, created_at)
         VALUES (:name, :email, :message, \'new\', UTC_TIMESTAMP())'
    );
    $statement->execute(['name' => $name, 'email' => $email, 'message' => $message]);
    $id = (int) $pdo->lastInsertId();
    miaradi_notify_admin('message de contact', $id, 'Nouveau message de contact MIARADI #' . $id, "Nom : {$name}\nE-mail : {$email}\n\nMessage :\n{$message}", $email);
    api_json([
        'data' => ['id' => $id, 'status' => 'received'],
        'message' => 'Votre message a bien été transmis.'
    ], 201);
} catch (Throwable $exception) {
    error_log('[miaradi-api] Public contact message submission failed: ' . $exception->getMessage());
    api_json([
        'error' => [
            'code' => 'contact_message_unavailable',
            'message' => 'Le message n’a pas pu être enregistré. Vérifiez que la migration de la messagerie est appliquée, puis réessayez.'
        ]
    ], 503);
}
