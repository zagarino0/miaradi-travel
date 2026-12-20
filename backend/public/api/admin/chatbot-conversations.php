<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/src/http.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
api_require_role('super_admin', 'manager');

$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
if ($method === 'GET') {
    try {
        $pdo = database_connection();
        $stmt = $pdo->query(
            "SELECT c.id, c.prospect_name, c.prospect_phone, c.prospect_email,
                    c.desired_departure_date, c.desired_return_date, c.traveler_count,
                    c.circuit_id, ci.title_fr AS circuit_title, c.status, c.consent_at,
                    c.created_at, c.updated_at,
                    (SELECT COUNT(*) FROM miaradi_chatbot_messages m WHERE m.conversation_id=c.id) AS message_count,
                    (SELECT m.content FROM miaradi_chatbot_messages m WHERE m.conversation_id=c.id ORDER BY m.id DESC LIMIT 1) AS last_message
             FROM miaradi_chatbot_conversations c
             LEFT JOIN miaradi_circuits ci ON ci.id=c.circuit_id
             WHERE c.channel='web'
             ORDER BY c.updated_at DESC, c.id DESC
             LIMIT 200"
        );
        $rows = $stmt->fetchAll();
        foreach ($rows as &$row) {
            $row['id'] = (int) $row['id'];
            $row['message_count'] = (int) $row['message_count'];
            $row['traveler_count'] = $row['traveler_count'] === null ? null : (int) $row['traveler_count'];
            $row['circuit_id'] = $row['circuit_id'] === null ? null : (int) $row['circuit_id'];
        }
        unset($row);
        api_json(['data' => $rows]);
    } catch (Throwable $e) {
        error_log('[miaradi-chatbot-admin] List failed: ' . $e->getMessage());
        api_json(['error' => ['code' => 'conversations_unavailable', 'message' => 'Impossible de charger les conversations.']], 503);
    }
}
if ($method === 'POST') {
    api_require_csrf();
    $input = api_read_json();
    $id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $status = $input['status'] ?? null;
    if (!$id || !is_string($status) || !in_array($status, ['open','qualified','handed_off','closed'], true)) {
        api_json(['error' => ['code' => 'validation_error', 'message' => 'Conversation ou statut invalide.']], 422);
    }
    try {
        $stmt = database_connection()->prepare('UPDATE miaradi_chatbot_conversations SET status=:status WHERE id=:id');
        $stmt->execute(['status' => $status, 'id' => $id]);
        if ($stmt->rowCount() === 0) {
            $check = database_connection()->prepare('SELECT id FROM miaradi_chatbot_conversations WHERE id=:id');
            $check->execute(['id' => $id]);
            if (!$check->fetch()) api_json(['error' => ['code' => 'not_found', 'message' => 'Conversation introuvable.']], 404);
        }
        api_json(['data' => ['id' => (int) $id, 'status' => $status]]);
    } catch (Throwable $e) {
        error_log('[miaradi-chatbot-admin] Status update failed: ' . $e->getMessage());
        api_json(['error' => ['code' => 'status_update_failed', 'message' => 'Impossible de modifier le statut.']], 503);
    }
}
if ($method === 'PATCH') {
    api_require_csrf();
    $input = api_read_json();
    $id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if (!$id) api_json(['error' => ['code' => 'validation_error', 'message' => 'Identifiant invalide.']], 422);
    try {
        $stmt = database_connection()->prepare('SELECT id, role, content, created_at FROM miaradi_chatbot_messages WHERE conversation_id=:id ORDER BY id ASC LIMIT 500');
        $stmt->execute(['id' => $id]);
        $messages = $stmt->fetchAll();
        api_json(['data' => ['messages' => $messages]]);
    } catch (Throwable $e) {
        error_log('[miaradi-chatbot-admin] History read failed: ' . $e->getMessage());
        api_json(['error' => ['code' => 'history_unavailable', 'message' => 'Impossible de charger l’historique.']], 503);
    }
}
header('Allow: GET, POST, PATCH');
api_json(['error' => ['code' => 'method_not_allowed', 'message' => 'Méthode HTTP non autorisée.']], 405);
