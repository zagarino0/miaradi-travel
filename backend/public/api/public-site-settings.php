<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=60, stale-while-revalidate=120');
try {
    $pdo = database_connection();
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM miaradi_site_settings WHERE setting_key IN ('agency_name','address','city','country','public_email','phone','default_language','enabled_languages','facebook_url','instagram_url','linkedin_url','footer_text','about_closing_background_image')");
    $settings = [];
    foreach ($stmt->fetchAll() as $row) {
        $key = (string)$row['setting_key'];
        $value = (string)$row['setting_value'];
        $settings[$key] = $key === 'enabled_languages' ? (json_decode($value, true) ?: ['fr','en']) : $value;
    }
    $settings += [
        'agency_name'=>'MIARADI-TRAVEL','address'=>'','city'=>'Mahajanga','country'=>'Madagascar','public_email'=>'','phone'=>'',
        'default_language'=>'fr',
        'enabled_languages'=>['fr','en'],'facebook_url'=>'','instagram_url'=>'','linkedin_url'=>'',
        'footer_text'=>'© MIARADI-TRAVEL','about_closing_background_image'=>''
    ];
    echo json_encode(['settings'=>$settings], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    error_log('[miaradi-public-settings] '.$e->getMessage());
    http_response_code(200);
    echo json_encode(['settings'=>[
      'agency_name'=>'MIARADI-TRAVEL','address'=>'','city'=>'Mahajanga','country'=>'Madagascar','public_email'=>'','phone'=>'',
      'default_language'=>'fr',
      'enabled_languages'=>['fr','en'],'facebook_url'=>'','instagram_url'=>'','linkedin_url'=>'',
      'footer_text'=>'© MIARADI-TRAVEL'
    ]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
