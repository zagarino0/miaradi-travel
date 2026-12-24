<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/src/http.php';

$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

try {
    api_require_role('super_admin', 'manager');
} catch (Throwable $exception) {
    error_log('[miaradi-api] Admin quotes authorization failed: ' . $exception->getMessage());
    api_json(['error' => ['code' => 'quotes_auth_unavailable', 'message' => 'Administration authorization is temporarily unavailable.']], 503);
}

/**
 * Read the live schema so this endpoint can return a controlled JSON error
 * instead of a PHP fatal error when production has an older schema.
 * This is read-only: it does not create or alter tables.
 */
function quotes_table_columns(PDO $pdo, string $table): array
{
    $statement = $pdo->query('SHOW COLUMNS FROM `' . str_replace('`', '', $table) . '`');
    $columns = [];
    foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $column) {
        if (isset($column['Field'])) {
            $columns[(string) $column['Field']] = true;
        }
    }
    return $columns;
}

if ($method === 'GET') {
    try {
        $pdo = database_connection();
        $quoteColumns = quotes_table_columns($pdo, 'miaradi_quote_requests');
        $required = ['id', 'full_name', 'email', 'message', 'created_at'];
        $missing = array_values(array_filter($required, static fn(string $column): bool => !isset($quoteColumns[$column])));
        if ($missing !== []) {
            throw new RuntimeException('miaradi_quote_requests is missing required columns: ' . implode(', ', $missing));
        }

        $optionalFields = [
            'phone' => 'phone',
            'desired_departure_date' => 'desired_departure_date',
            'desired_return_date' => 'desired_return_date',
            'traveler_count' => 'traveler_count',
            'circuit_id' => 'circuit_id',
            'message' => 'message',
            'reply_subject' => 'reply_subject',
            'reply_message' => 'reply_message',
            'replied_at' => 'replied_at',
            'preferred_language' => 'preferred_language',
            'status' => 'status',
            'privacy_consent_at' => 'privacy_consent_at',
            'created_at' => 'created_at',
        ];
        $select = ['q.id', 'q.full_name', 'q.email'];
        foreach ($optionalFields as $column => $alias) {
            $select[] = isset($quoteColumns[$column]) ? 'q.`' . $column . '` AS `' . $alias . '`' : 'NULL AS `' . $alias . '`';
        }

        $join = '';
        $hasCircuitJoin = isset($quoteColumns['circuit_id']);
        if ($hasCircuitJoin) {
            try {
                $circuitColumns = quotes_table_columns($pdo, 'miaradi_circuits');
                if (isset($circuitColumns['id'])) {
                    $select[] = isset($circuitColumns['title_fr']) ? 'c.title_fr AS circuit_title_fr' : 'NULL AS circuit_title_fr';
                    $select[] = isset($circuitColumns['title_en']) ? 'c.title_en AS circuit_title_en' : 'NULL AS circuit_title_en';
                    $join = ' LEFT JOIN miaradi_circuits c ON c.id = q.circuit_id';
                } else {
                    $select[] = 'NULL AS circuit_title_fr';
                    $select[] = 'NULL AS circuit_title_en';
                }
            } catch (Throwable $ignored) {
                $select[] = 'NULL AS circuit_title_fr';
                $select[] = 'NULL AS circuit_title_en';
            }
        } else {
            $select[] = 'NULL AS circuit_title_fr';
            $select[] = 'NULL AS circuit_title_en';
        }

        $where = isset($quoteColumns['message'])
            ? " WHERE q.message IS NULL OR q.message NOT LIKE 'AVIS CLIENT À VÉRIFIER%'"
            : '';
        $stmt = $pdo->query(
            'SELECT ' . implode(', ', $select) .
            ' FROM miaradi_quote_requests q' . $join .
            $where .
            ' ORDER BY q.created_at DESC, q.id DESC LIMIT 200'
        );
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as &$row) {
            $row['id'] = (int) $row['id'];
            $row['traveler_count'] = $row['traveler_count'] === null ? null : (int) $row['traveler_count'];
            $row['circuit_id'] = $row['circuit_id'] === null ? null : (int) $row['circuit_id'];
        }
        unset($row);
        api_json(['data' => $rows, 'meta' => ['limit' => 200]]);
    } catch (Throwable $exception) {
        error_log('[miaradi-api] Admin quotes read failed: ' . $exception->getMessage());
        api_json(['error' => ['code' => 'quotes_unavailable', 'message' => 'Quote requests could not be loaded. Check the server log for the schema or database error.']], 503);
    }
}

if (!in_array($method, ['PATCH', 'DELETE'], true)) {
    header('Allow: GET, PATCH, DELETE');
    api_json(['error' => ['code' => 'method_not_allowed', 'message' => 'HTTP method not allowed.']], 405);
}

api_require_csrf();
$input = api_read_json();
if ($method === 'DELETE') {
    $deleteId = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if (!$deleteId) {
        api_json(['error' => ['code' => 'validation_error', 'message' => 'Quote ID is invalid.']], 422);
    }
    try {
        $pdo = database_connection();
        $quoteColumns = quotes_table_columns($pdo, 'miaradi_quote_requests');
        if (!isset($quoteColumns['id'])) {
            throw new RuntimeException('miaradi_quote_requests is missing id column.');
        }
        $delete = $pdo->prepare('DELETE FROM miaradi_quote_requests WHERE id = :id');
        $delete->execute(['id' => $deleteId]);
        if ($delete->rowCount() < 1) {
            api_json(['error' => ['code' => 'not_found', 'message' => 'Quote request not found.']], 404);
        }
        api_json(['data' => ['id' => (int) $deleteId, 'deleted' => true]]);
    } catch (Throwable $exception) {
        error_log('[miaradi-api] Admin quote delete failed: ' . $exception->getMessage());
        api_json(['error' => ['code' => 'quote_delete_failed', 'message' => 'La demande ne peut pas être supprimée. Vérifiez les dépendances en base et les journaux serveur.']], 503);
    }
}
$id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$status = $input['status'] ?? null;
$allowed = ['new', 'in_progress', 'replied', 'closed', 'spam'];
if (!$id || !is_string($status) || !in_array($status, $allowed, true)) {
    api_json(['error' => ['code' => 'validation_error', 'message' => 'Quote ID or status is invalid.']], 422);
}

try {
    $pdo = database_connection();
    $quoteColumns = quotes_table_columns($pdo, 'miaradi_quote_requests');
    if (!isset($quoteColumns['id'], $quoteColumns['status'])) {
        throw new RuntimeException('miaradi_quote_requests is missing id/status columns.');
    }
    $stmt = $pdo->prepare('UPDATE miaradi_quote_requests SET status = :status WHERE id = :id');
    $stmt->execute(['status' => $status, 'id' => $id]);
    $exists = $pdo->prepare('SELECT id FROM miaradi_quote_requests WHERE id = :id');
    $exists->execute(['id' => $id]);
    if (!$exists->fetchColumn()) {
        api_json(['error' => ['code' => 'not_found', 'message' => 'Quote request not found.']], 404);
    }
    api_json(['data' => ['id' => (int) $id, 'status' => $status]]);
} catch (Throwable $exception) {
    error_log('[miaradi-api] Admin quote update failed: ' . $exception->getMessage());
    api_json(['error' => ['code' => 'quote_update_failed', 'message' => 'Quote status could not be updated.']], 503);
}
