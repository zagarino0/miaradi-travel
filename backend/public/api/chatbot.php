<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/src/http.php';

api_method('POST');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$input = api_read_json();
$message = trim((string) ($input['message'] ?? ''));
$visitorKey = strtolower(trim((string) ($input['visitorKey'] ?? '')));
if ($message === '' || mb_strlen($message) > 2000) {
    api_json(['error' => ['code' => 'invalid_message', 'message' => 'Le message doit contenir entre 1 et 2000 caractères.']], 422);
}
if (!preg_match('/^[a-f0-9]{64}$/', $visitorKey)) {
    api_json(['error' => ['code' => 'invalid_visitor_key', 'message' => 'Identifiant de conversation invalide.']], 422);
}
$apiKey = trim((string) app_env('OPENAI_API_KEY', ''));
if ($apiKey === '') {
    api_json(['error' => ['code' => 'chatbot_not_configured', 'message' => 'Le conseiller virtuel est momentanément indisponible. Vous pouvez nous contacter via le formulaire de contact.']], 503);
}
if (!function_exists('curl_init')) {
    api_json(['error' => ['code' => 'curl_unavailable', 'message' => 'Service temporairement indisponible.']], 503);
}

try {
    $pdo = database_connection();
    api_enforce_rate_limit($pdo, 'chatbot-message', [(string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown'), $visitorKey], 20, 3600, 3600);

    // L'historique reste temporaire dans le navigateur; aucun message n'est enregistré ici.
    $historyInput = $input['history'] ?? [];
    if (!is_array($historyInput)) {
        api_json(['error' => ['code' => 'invalid_history', 'message' => 'Historique de conversation invalide.']], 422);
    }
    $history = [];
    foreach (array_slice($historyInput, -12) as $item) {
        if (!is_array($item) || !in_array(($item['role'] ?? ''), ['user', 'assistant'], true) || !is_string($item['content'] ?? null)) {
            continue;
        }
        $content = trim($item['content']);
        if ($content !== '' && mb_strlen($content) <= 2000) {
            $history[] = ['role' => $item['role'], 'content' => $content];
        }
    }
    if (!$history || ($history[count($history) - 1]['role'] ?? '') !== 'user') {
        $history[] = ['role' => 'user', 'content' => $message];
    }

    $circuitsStmt = $pdo->query("SELECT title_fr, title_en, summary_fr, summary_en, region, theme, duration_min, duration_max, duration_nights FROM miaradi_circuits WHERE is_published = 1 ORDER BY sort_order ASC, id ASC LIMIT 50");
    $circuits = $circuitsStmt->fetchAll();
    $circuitContext = json_encode($circuits, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]';

    $system = "Tu es l'assistant de MIARADI-TRAVEL, agence de voyages à Madagascar. Réponds dans la langue du visiteur (français, anglais ou malgache si possible), clairement et poliment. Utilise uniquement les informations de circuits ci-dessous. N'invente jamais de prix, disponibilité, durée ou prestation. Réponds aux questions générales sans demander de coordonnées. Si le visiteur demande explicitement un devis, un prix personnalisé ou souhaite réserver/organiser un voyage, explique que le formulaire de demande de devis va s'ouvrir et invite-le à le remplir; ne demande pas ses coordonnées directement dans le chat. Ne prétends pas avoir enregistré une réservation. Circuits publiés (données JSON): " . $circuitContext;

    $payload = [
        'model' => trim((string) app_env('OPENAI_MODEL', 'gpt-4.1-mini')),
        'instructions' => $system,
        'input' => array_map(static fn(array $item): array => ['role' => $item['role'], 'content' => $item['content']], $history),
        'max_output_tokens' => 500,
        'store' => false,
    ];
    $ch = curl_init('https://api.openai.com/v1/responses');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 25,
        CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $apiKey, 'Content-Type: application/json'],
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
    ]);
    $raw = curl_exec($ch);
    $httpStatus = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    if (!is_string($raw) || $httpStatus < 200 || $httpStatus >= 300) {
        error_log('[miaradi-chatbot] OpenAI API failed; HTTP ' . $httpStatus . '; ' . $curlError . '; ' . substr((string) $raw, 0, 400));
        api_json(['error' => ['code' => 'ai_unavailable', 'message' => 'Je rencontre un problème temporaire. Vous pouvez réessayer ou contacter notre équipe.']], 502);
    }
    $decoded = json_decode($raw, true);
    $answer = '';
    foreach (($decoded['output'] ?? []) as $item) {
        foreach (($item['content'] ?? []) as $content) {
            if (($content['type'] ?? '') === 'output_text' && is_string($content['text'] ?? null)) {
                $answer .= $content['text'];
            }
        }
    }
    $answer = trim($answer);
    if ($answer === '') {
        api_json(['error' => ['code' => 'empty_ai_response', 'message' => 'Je n’ai pas pu formuler une réponse. Réessayez.']], 502);
    }
    $lastUserMessage = mb_strtolower($message);
    $showQuoteForm = (bool) preg_match('/\b(devis|demande de prix|prix personnalisé|tarif personnalisé|quote|quotation|estimate|réserver|réservation|booking|mangataka devis)\b/u', $lastUserMessage);
    echo json_encode(['reply' => $answer, 'showQuoteForm' => $showQuoteForm], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
} catch (Throwable $exception) {
    error_log('[miaradi-chatbot] ' . $exception->getMessage());
    api_json(['error' => ['code' => 'chatbot_error', 'message' => 'Le service est momentanément indisponible.']], 500);
}
