<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/src/http.php';
require_once dirname(__DIR__, 2) . '/src/notifications.php';

api_method('POST');

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$input = api_read_json();
$name = api_clean_text($input['fullName'] ?? null, 180, true);
$email = api_clean_text($input['email'] ?? null, 254, true);
$message = api_clean_text($input['message'] ?? null, 5000, true);
$language = strtolower((string) ($input['language'] ?? 'fr'));
$date = $input['departureDate'] ?? null;
$returnDate = $input['returnDate'] ?? null;
$count = $input['travelerCount'] ?? null;
$circuitId = $input['circuitId'] ?? null;
$phone = api_clean_text($input['phone'] ?? null, 40, true);
$consent = $input['privacyConsent'] ?? false;

if ($phone === '' || strlen($phone) > 40 || preg_match('/^[+0-9(). -]{7,40}$/', $phone) !== 1 || preg_match('/[0-9]{7,}/', $phone) !== 1) {
    api_json(['error' => ['code' => 'invalid_phone', 'message' => 'Please provide a valid phone or WhatsApp number.']], 422);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    api_json(['error' => ['code' => 'invalid_email', 'message' => 'Please provide a valid email address.']], 422);
}
if (!in_array($language, ['fr', 'en'], true)) {
    api_json(['error' => ['code' => 'invalid_language', 'message' => 'Language must be fr or en.']], 422);
}
if ($consent !== true) {
    api_json(['error' => ['code' => 'consent_required', 'message' => 'Privacy consent is required to send this request.']], 422);
}
if ($date !== null && (!is_string($date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !checkdate((int) substr($date, 5, 2), (int) substr($date, 8, 2), (int) substr($date, 0, 4)))) {
    api_json(['error' => ['code' => 'invalid_departure_date', 'message' => 'Departure date must be a valid YYYY-MM-DD date.']], 422);
}
if ($returnDate !== null && (!is_string($returnDate) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $returnDate) || !checkdate((int) substr($returnDate, 5, 2), (int) substr($returnDate, 8, 2), (int) substr($returnDate, 0, 4)))) {
    api_json(['error' => ['code' => 'invalid_return_date', 'message' => 'Return date must be a valid YYYY-MM-DD date.']], 422);
}
if ($date !== null && $returnDate !== null && $returnDate < $date) {
    api_json(['error' => ['code' => 'return_before_departure', 'message' => 'Return date must be on or after departure date.']], 422);
}
if ($count !== null && (!is_int($count) || $count < 1 || $count > 100)) {
    api_json(['error' => ['code' => 'invalid_traveler_count', 'message' => 'Traveler count must be between 1 and 100.']], 422);
}
if ($circuitId !== null && (!is_int($circuitId) || $circuitId < 1)) {
    api_json(['error' => ['code' => 'invalid_circuit', 'message' => 'Circuit ID must be a positive integer.']], 422);
}

try {
    $pdo = database_connection();
    api_enforce_rate_limit(
        $pdo,
        'quote-submit',
        [(string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown'), $email],
        5,
        3600,
        3600
    );

    if ($circuitId !== null) {
        $check = $pdo->prepare('SELECT id FROM miaradi_circuits WHERE id = :id AND is_published = 1 LIMIT 1');
        $check->execute(['id' => $circuitId]);
        if (!$check->fetch()) {
            api_json(['error' => ['code' => 'circuit_not_found', 'message' => 'The selected circuit is not available.']], 422);
        }
    }

    $statement = $pdo->prepare(
        'INSERT INTO miaradi_quote_requests
            (full_name, email, phone, desired_departure_date, desired_return_date, traveler_count, circuit_id, message, preferred_language, status, privacy_consent_at)
         VALUES
            (:full_name, :email, :phone, :departure_date, :return_date, :traveler_count, :circuit_id, :message, :language, :status, UTC_TIMESTAMP())'
    );
    $statement->execute([
        'full_name' => $name,
        'email' => $email,
        'phone' => $phone,
        'departure_date' => $date,
        'return_date' => $returnDate,
        'traveler_count' => $count,
        'circuit_id' => $circuitId,
        'message' => $message,
        'language' => $language,
        'status' => 'new',
    ]);

    $quoteId = (int) $pdo->lastInsertId();
    $circuitLabel = $circuitId === null ? 'Sur mesure' : 'Circuit #' . $circuitId;
    miaradi_notify_admin(
        'demande de devis',
        $quoteId,
        'Nouvelle demande de devis MIARADI n°' . $quoteId,
        "Nom : {$name}\nE-mail : {$email}\nTéléphone / WhatsApp : {$phone}\nCircuit : {$circuitLabel}\nDépart : " . ($date ?? 'Non précisé') .
        "\nRetour : " . ($returnDate ?? 'Non précisé') .
        "\nVoyageurs : " . ($count === null ? 'Non précisé' : (string) $count) . "\n\nMessage :\n{$message}",
        $email
    );

    api_json(['data' => ['id' => $quoteId, 'status' => 'received'], 'message' => 'Your request has been received.'], 201);
} catch (Throwable $exception) {
    error_log('[miaradi-api] Quote creation failed: ' . $exception->getMessage());
    api_json(['error' => ['code' => 'quote_unavailable', 'message' => 'The request could not be saved. Please try again later.']], 503);
}
