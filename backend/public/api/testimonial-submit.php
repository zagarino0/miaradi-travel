<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/http.php';
require_once dirname(__DIR__, 2) . '/src/notifications.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
api_method('POST');
$input = api_read_json();
$name = api_clean_text($input['fullName'] ?? null, 160, true);
$email = api_clean_text($input['email'] ?? null, 254, true);
$review = api_clean_text($input['message'] ?? null, 3000, true);
$rating = filter_var($input['rating'] ?? null, FILTER_VALIDATE_INT);
$consent = $input['privacyConsent'] ?? false;
if ($name === '' || mb_strlen($name) < 2) api_json(['error'=>['code'=>'invalid_name','message'=>'Veuillez saisir votre nom complet.']],422);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) api_json(['error'=>['code'=>'invalid_email','message'=>'Veuillez saisir une adresse e-mail valide.']],422);
if ($review === '' || mb_strlen($review) < 10) api_json(['error'=>['code'=>'invalid_review','message'=>'Votre avis doit contenir au moins 10 caractères.']],422);
if ($rating === false || $rating < 1 || $rating > 5) api_json(['error'=>['code'=>'invalid_rating','message'=>'Veuillez choisir une note entre 1 et 5 étoiles.']],422);
if ($consent !== true) api_json(['error'=>['code'=>'consent_required','message'=>'Votre accord est nécessaire pour transmettre votre avis.']],422);
try {
  $pdo = database_connection();
  api_enforce_rate_limit($pdo, 'testimonial-submit', [(string)($_SERVER['REMOTE_ADDR'] ?? 'unknown'), $email], 5, 3600, 3600);
  $stmt = $pdo->prepare('INSERT INTO miaradi_testimonials (author_name, author_email, author_role, review_text, rating, is_published, sort_order) VALUES (?, ?, ?, ?, ?, 0, 0)');
  $stmt->execute([$name, $email, 'Avis en attente de validation', $review, $rating]);
  $id = (int)$pdo->lastInsertId();
  miaradi_notify_admin('avis client', $id, 'Nouvel avis client MIARADI #' . $id, "Voyageur : {$name}\nE-mail : {$email}\nNote : {$rating}/5\n\nAvis :\n{$review}", $email);
  api_json(['data'=>['id'=>$id,'status'=>'pending'],'message'=>'Votre avis a été transmis pour vérification.'],201);
} catch (Throwable $e) {
  error_log('[miaradi-api] Public testimonial submission failed: '.$e->getMessage());
  api_json(['error'=>['code'=>'testimonial_unavailable','message'=>'Impossible de transmettre votre avis pour le moment. Veuillez réessayer plus tard.']],503);
}
