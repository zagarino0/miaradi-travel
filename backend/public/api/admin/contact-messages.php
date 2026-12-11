<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/http.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$method = strtoupper((string)($_SERVER['REQUEST_METHOD'] ?? 'GET'));
$pdo = database_connection();

if ($method === 'POST' && empty($_SESSION['admin_id'])) {
    $input = json_decode((string)file_get_contents('php://input'), true);
    if (!is_array($input)) api_json(['error'=>['message'=>'Données invalides.']], 400);
    $name = trim((string)($input['fullName'] ?? ''));
    $email = trim((string)($input['email'] ?? ''));
    $message = trim((string)($input['message'] ?? ''));
    $consent = ($input['privacyConsent'] ?? false) === true;
    if ($name === '' || mb_strlen($name) > 180 || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email)>254 || $message === '' || mb_strlen($message)>10000 || !$consent) {
        api_json(['error'=>['code'=>'validation_error','message'=>'Vérifiez votre nom, votre adresse e-mail, votre message et votre consentement.']], 422);
    }
    try {
        $stmt=$pdo->prepare('INSERT INTO miaradi_contact_messages(full_name,email,message,status,created_at) VALUES(:name,:email,:message,\'new\',UTC_TIMESTAMP())');
        $stmt->execute(['name'=>$name,'email'=>$email,'message'=>$message]);
        api_json(['data'=>['id'=>(int)$pdo->lastInsertId(),'status'=>'received'],'message'=>'Votre message a bien été transmis.'],201);
    } catch (Throwable $e) {
        error_log('[miaradi-api] Contact message save failed: '.$e->getMessage());
        api_json(['error'=>['code'=>'message_unavailable','message'=>'Le message n’a pas pu être enregistré. Réessayez plus tard.']],503);
    }
}
api_require_role('super_admin','manager','editor');
if ($method === 'GET') {
    try {
        $rows=$pdo->query('SELECT id,full_name,email,message,status,created_at FROM miaradi_contact_messages ORDER BY CASE status WHEN \'new\' THEN 0 WHEN \'read\' THEN 1 WHEN \'replied\' THEN 2 ELSE 3 END, created_at DESC, id DESC')->fetchAll(PDO::FETCH_ASSOC);
        api_json(['data'=>['messages'=>$rows]]);
    } catch (Throwable $e) {
        error_log('[miaradi-api] Contact message list failed: '.$e->getMessage());
        api_json(['error'=>['code'=>'messages_unavailable','message'=>'Impossible de charger les messages. Vérifiez que la migration est appliquée.']],503);
    }
}
api_method('POST');
api_require_csrf();
$input=$_POST;
$action=(string)($input['action']??'');
$id=filter_var($input['id']??null,FILTER_VALIDATE_INT);
if (!$id || $id<1) api_json(['error'=>['message'=>'Identifiant invalide.']],422);
try {
    if ($action==='status') {
        $status=(string)($input['status']??'');
        if (!in_array($status,['new','read','replied','archived'],true)) api_json(['error'=>['message'=>'Statut invalide.']],422);
        $s=$pdo->prepare('UPDATE miaradi_contact_messages SET status=? WHERE id=?');
        $s->execute([$status,$id]);
    } elseif ($action==='delete') {
        $s=$pdo->prepare('DELETE FROM miaradi_contact_messages WHERE id=?');
        $s->execute([$id]);
    } else api_json(['error'=>['message'=>'Action inconnue.']],422);
    api_json(['data'=>['ok'=>true]]);
} catch (Throwable $e) {
    error_log('[miaradi-api] Contact message action failed: '.$e->getMessage());
    api_json(['error'=>['message'=>'Impossible d’appliquer cette action.']],503);
}
