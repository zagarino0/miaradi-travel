<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/src/http.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
if ($method === 'GET') {
    api_require_role('super_admin', 'manager', 'editor');
    try {
        $stmt = database_connection()->prepare(
            'SELECT setting_value FROM miaradi_site_settings WHERE setting_key = :key LIMIT 1'
        );
        $stmt->execute(['key' => 'about_closing_background_image']);
        api_json(['data' => ['image' => (string) ($stmt->fetchColumn() ?: '')]]);
    } catch (Throwable $exception) {
        error_log('[miaradi-api] About background read failed: ' . $exception->getMessage());
        api_json(['error' => ['code' => 'settings_unavailable', 'message' => 'Impossible de charger le fond de la section.']], 503);
    }
}
if ($method !== 'POST') {
    header('Allow: GET, POST');
    api_json(['error' => ['code' => 'method_not_allowed', 'message' => 'HTTP method not allowed.']], 405);
}
api_require_role('super_admin', 'manager');
api_require_csrf();

$input = api_read_json();
$image = trim((string) ($input['image'] ?? ''));
if (strlen($image) > 1500) {
    api_json(['error' => ['code' => 'invalid_image', 'message' => 'L’adresse de l’image est trop longue.']], 422);
}
if ($image !== '') {
    $validUrl = filter_var($image, FILTER_VALIDATE_URL) && in_array(strtolower((string) parse_url($image, PHP_URL_SCHEME)), ['https', 'http'], true);
    $validPath = preg_match('~^(?:/?(?:images|assets|uploads)/)[a-zA-Z0-9_./% -]+(?:\.[a-zA-Z0-9]{2,6})(?:\?[a-zA-Z0-9_=&%.-]*)?$~', $image) === 1;
    if (!$validUrl && !$validPath) {
        api_json(['error' => ['code' => 'invalid_image', 'message' => 'Utilisez une URL HTTP(S) ou un chemin local dans images/, assets/ ou uploads/.']], 422);
    }
}
try {
    $stmt = database_connection()->prepare(
        'INSERT INTO miaradi_site_settings (setting_key, setting_value)
         VALUES (:key, :value)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
    );
    $stmt->execute(['key' => 'about_closing_background_image', 'value' => $image]);
    api_json(['data' => ['saved' => true, 'image' => $image]]);
} catch (Throwable $exception) {
    error_log('[miaradi-api] About background save failed: ' . $exception->getMessage());
    api_json(['error' => ['code' => 'settings_unavailable', 'message' => 'Impossible d’enregistrer le fond. Vérifiez la configuration de la table des paramètres du site.']], 503);
}
