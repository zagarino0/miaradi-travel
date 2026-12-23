<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/http.php';
api_method('POST');
$input=api_read_json();
if (($input['consent'] ?? false)!==true) api_json(['error'=>['code'=>'consent_required','message'=>'Votre accord est nécessaire.']],422);
$key=strtolower(trim((string)($input['visitorKey']??'')));
if (!preg_match('/^[a-f0-9]{64}$/',$key)) api_json(['error'=>['code'=>'invalid_visitor_key','message'=>'Identifiant de conversation invalide.']],422);
$name=api_clean_text($input['name']??null,180);
$email=api_clean_text($input['email']??null,254);
$phone=api_clean_text($input['phone']??null,40);
$departure=api_clean_text($input['departureDate']??null,10);
$return=api_clean_text($input['returnDate']??null,10);
$count=$input['travelerCount']??null;
$circuit=$input['circuitId']??null;
if ($email!==null && !filter_var($email,FILTER_VALIDATE_EMAIL)) api_json(['error'=>['code'=>'invalid_email','message'=>'Adresse e-mail invalide.']],422);
foreach (['departureDate'=>$departure,'returnDate'=>$return] as $field=>$date) {
  if ($date!==null) { $parsed=DateTimeImmutable::createFromFormat('!Y-m-d',$date); if (!$parsed || $parsed->format('Y-m-d')!==$date) api_json(['error'=>['code'=>'invalid_date','message'=>'Date invalide.']],422); }
}
if ($departure!==null && $return!==null && $return<$departure) api_json(['error'=>['code'=>'invalid_date_range','message'=>'La date de retour doit suivre la date de départ.']],422);
if ($count!==null && (!filter_var($count,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>100]]))) api_json(['error'=>['code'=>'invalid_traveler_count','message'=>'Nombre de voyageurs invalide.']],422);
if ($circuit!==null && (!filter_var($circuit,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]))) api_json(['error'=>['code'=>'invalid_circuit','message'=>'Circuit invalide.']],422);
try {
  $pdo=database_connection();
  api_enforce_rate_limit($pdo,'chatbot-lead',[(string)($_SERVER['REMOTE_ADDR']??'unknown'),$key],10,3600,3600);
  $lookup=$pdo->prepare("SELECT id FROM miaradi_chatbot_conversations WHERE visitor_key=:key AND channel='web' LIMIT 1");
  $lookup->execute(['key'=>$key]); $id=$lookup->fetchColumn();
  if (!$id) {
    $create=$pdo->prepare("INSERT INTO miaradi_chatbot_conversations (channel, visitor_key, consent_at) VALUES ('web', :key, UTC_TIMESTAMP())");
    $create->execute(['key'=>$key]); $id=(int)$pdo->lastInsertId();
  }
  if ($circuit!==null) { $check=$pdo->prepare('SELECT id FROM miaradi_circuits WHERE id=:id AND is_published=1');$check->execute(['id'=>$circuit]);if(!$check->fetchColumn())api_json(['error'=>['code'=>'invalid_circuit','message'=>'Circuit indisponible.']],422); }
  $stmt=$pdo->prepare("UPDATE miaradi_chatbot_conversations SET prospect_name=COALESCE(:name,prospect_name), prospect_email=COALESCE(:email,prospect_email), prospect_phone=COALESCE(:phone,prospect_phone), desired_departure_date=COALESCE(:departure,desired_departure_date), desired_return_date=COALESCE(:return_date,desired_return_date), traveler_count=COALESCE(:traveler_count,traveler_count), circuit_id=COALESCE(:circuit_id,circuit_id), status=CASE WHEN status='open' THEN 'qualified' ELSE status END WHERE id=:id");
  $stmt->execute(['name'=>$name,'email'=>$email,'phone'=>$phone,'departure'=>$departure,'return_date'=>$return,'traveler_count'=>$count===null?null:(int)$count,'circuit_id'=>$circuit===null?null:(int)$circuit,'id'=>(int)$id]);
  api_json(['data'=>['conversationId'=>(int)$id],'message'=>'Vos informations ont bien été transmises à MIARADI-TRAVEL.']);
} catch (Throwable $e) {
  error_log('[miaradi-chatbot-lead] '.$e->getMessage());
  api_json(['error'=>['code'=>'lead_save_failed','message'=>'Impossible d’enregistrer vos informations pour le moment.']],503);
}
