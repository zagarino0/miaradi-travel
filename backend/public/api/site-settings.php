<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function settings_json(array $payload, int $status = 200): never {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
function require_admin_settings(): void {
    if (empty($_SESSION['admin_id']) || empty($_SESSION['admin_email']) || !isset($_SESSION['admin_auth_version'])) {
        settings_json(['error' => 'unauthorized', 'message' => 'Connexion administrateur requise.'], 401);
    }
}
function settings_clean(array $input): array {
    $allowed = ['agency_name'=>180,'address'=>255,'city'=>120,'country'=>120,'public_email'=>254,'quote_email'=>254,'phone'=>40,'whatsapp'=>40,'default_language'=>2,'facebook_url'=>500,'instagram_url'=>500,'linkedin_url'=>500,'footer_text'=>255];
    $result = [];
    foreach ($allowed as $key => $max) {
        if (!array_key_exists($key, $input) || !is_scalar($input[$key])) continue;
        $value = trim((string)$input[$key]);
        if (strlen($value) > $max) settings_json(['error'=>'validation','message'=>'Champ trop long : '.$key], 422);
        if (in_array($key, ['public_email','quote_email'], true) && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) settings_json(['error'=>'validation','message'=>'Adresse e-mail invalide.'], 422);
        if (in_array($key, ['facebook_url','instagram_url','linkedin_url'], true) && $value !== '') {
            $host = strtolower((string) parse_url($value, PHP_URL_HOST));
            $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));
            $domains = ['facebook_url'=>['facebook.com','www.facebook.com','m.facebook.com','fb.com','www.fb.com'],'instagram_url'=>['instagram.com','www.instagram.com'],'linkedin_url'=>['linkedin.com','www.linkedin.com']];
            $validDomain = false;
            foreach ($domains[$key] as $domain) {
                if ($host === $domain || str_ends_with($host, '.'.$domain)) { $validDomain = true; break; }
            }
            if (!filter_var($value, FILTER_VALIDATE_URL) || !in_array($scheme, ['http','https'], true) || !$validDomain) {
                $labels = ['facebook_url'=>'Facebook','instagram_url'=>'Instagram','linkedin_url'=>'LinkedIn'];
                settings_json(['error'=>'validation','message'=>'Le lien '.$labels[$key].' doit être une URL valide du réseau correspondant. Laissez le champ vide si le compte n’existe pas encore.'], 422);
            }
        }
        $result[$key] = $value;
    }
    if (isset($result['default_language']) && !in_array($result['default_language'], ['fr','en'], true)) settings_json(['error'=>'validation','message'=>'Langue par défaut invalide.'], 422);
    if (array_key_exists('enabled_languages', $input)) {
        $languages = $input['enabled_languages'];
        if (!is_array($languages) || !$languages || array_diff($languages, ['fr','en'])) settings_json(['error'=>'validation','message'=>'Sélectionnez au moins une langue valide.'], 422);
        $default = $result['default_language'] ?? 'fr';
        if (!in_array($default, $languages, true)) settings_json(['error'=>'validation','message'=>'La langue par défaut doit être activée.'], 422);
        $result['enabled_languages'] = json_encode(array_values(array_unique($languages)), JSON_UNESCAPED_UNICODE);
    }
    return $result;
}
try {
    $pdo = database_connection();
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        require_admin_settings();
        $rows = $pdo->query('SELECT setting_key, setting_value FROM miaradi_site_settings')->fetchAll();
        $settings = [];
        foreach ($rows as $row) {
            $value = (string)$row['setting_value'];
            $settings[$row['setting_key']] = $row['setting_key'] === 'enabled_languages' ? (json_decode($value, true) ?: ['fr','en']) : $value;
        }
        settings_json(['settings'=>$settings]);
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') settings_json(['error'=>'method_not_allowed'], 405);
    require_admin_settings();
    $provided = (string)($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    $session = (string)($_SESSION['csrf_token'] ?? '');
    if ($session === '' || !hash_equals($session, $provided)) settings_json(['error'=>'csrf','message'=>'Session expirée. Rechargez la page.'], 403);
    $input = json_decode((string)file_get_contents('php://input'), true);
    if (!is_array($input)) settings_json(['error'=>'invalid_json'], 400);
    $settings = settings_clean($input);
    if (!$settings) settings_json(['error'=>'empty','message'=>'Aucun paramètre à enregistrer.'], 422);
    $stmt = $pdo->prepare('INSERT INTO miaradi_site_settings (setting_key, setting_value) VALUES (:setting_key, :setting_value) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
    foreach ($settings as $key=>$value) $stmt->execute(['setting_key'=>$key,'setting_value'=>$value]);
    settings_json(['success'=>true,'message'=>'Paramètres enregistrés.','saved'=>array_keys($settings)]);
} catch (Throwable $exception) {
    error_log('[miaradi-site-settings] '.$exception->getMessage());
    settings_json(['error'=>'server_error','message'=>'Impossible de charger ou enregistrer les paramètres. Vérifiez que la migration 021 est appliquée.'], 500);
}
