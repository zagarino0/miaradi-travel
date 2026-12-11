<?php
declare(strict_types=1);
require_once dirname(__DIR__, 3) . '/src/http.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$method = strtoupper((string)($_SERVER['REQUEST_METHOD'] ?? 'GET'));
try {
    $pdo = database_connection();
} catch (Throwable $e) {
    error_log('[miaradi-api] Contact messages database connection failed: '.$e->getMessage());
    api_json(['error'=>['code'=>'messages_unavailable','message'=>'Connexion à la base de données impossible. Vérifiez la configuration du serveur.']],503);
}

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
    } elseif ($action==='reply') {
        $reply=trim((string)($input['reply']??''));
        if ($reply==='' || mb_strlen($reply)>10000) api_json(['error'=>['message'=>'La réponse est obligatoire et limitée à 10 000 caractères.']],422);
        $lookup=$pdo->prepare('SELECT full_name,email FROM miaradi_contact_messages WHERE id=?');
        $lookup->execute([$id]);
        $contact=$lookup->fetch(PDO::FETCH_ASSOC);
        if (!$contact) api_json(['error'=>['message'=>'Message introuvable.']],404);
        $recipient=(string)$contact['email'];
        $subject='Réponse à votre message — MIARADI-TRAVEL';
        $from=(string)(app_env('MIARADI_CONTACT_FROM') ?: app_env('MAIL_FROM') ?: '');
        if ($from==='' || !filter_var($from,FILTER_VALIDATE_EMAIL)) api_json(['error'=>['message'=>'Le service d’envoi d’e-mails n’est pas configuré. Configurez MIARADI_CONTACT_FROM.']],503);
        $headers=['MIME-Version: 1.0','Content-Type: text/plain; charset=UTF-8','From: MIARADI-TRAVEL <'.$from.'>','Reply-To: '.$from];
        $body="Bonjour ".(string)$contact['full_name'].",\n\n".$reply."\n\nCordialement,\nL’équipe MIARADI-TRAVEL";
        if (!mail($recipient,'=?UTF-8?B?'.base64_encode($subject).'?=',$body,implode("\r\n",$headers))) api_json(['error'=>['message'=>'L’envoi de l’e-mail a échoué. Vérifiez la configuration du serveur de messagerie.']],503);
        $s=$pdo->prepare("UPDATE miaradi_contact_messages SET status='replied' WHERE id=?");
        $s->execute([$id]);
    } elseif ($action==='delete') {
        $s=$pdo->prepare('DELETE FROM miaradi_contact_messages WHERE id=?');
        $s->execute([$id]);
    } else api_json(['error'=>['message'=>'Action inconnue.']],422);
    api_json(['data'=>['ok'=>true]]);
} catch (Throwable $e) {
    error_log('[miaradi-api] Contact message action failed: '.$e->getMessage());
    api_json(['error'=>['message'=>'Impossible d’appliquer cette action.']],503);
}
