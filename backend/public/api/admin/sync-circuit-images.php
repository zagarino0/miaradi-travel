<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/src/http.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
api_require_role('super_admin', 'manager', 'editor');

function circuit_image_sync_json(array $payload, int $status = 200): never {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

if (strtoupper((string)($_SERVER['REQUEST_METHOD'] ?? 'GET')) !== 'POST') {
    header('Allow: POST');
    circuit_image_sync_json(['error' => ['code' => 'method_not_allowed', 'message' => 'Utilisez POST pour synchroniser les médias.']], 405);
}
api_require_csrf();

try {
    $db = database_connection();
    // Read every circuit, not only one selected circuit. A page may be unpublished;
    // its media are still indexed, while the public API controls publication.
    $sql = 'SELECT c.id AS circuit_id, c.title_fr, c.title_en, c.region, c.image_path,
                   p.hero_image, p.itinerary_json
            FROM miaradi_circuits c
            LEFT JOIN miaradi_circuit_pages p ON p.circuit_id = c.id
            ORDER BY c.id ASC';
    $rows = $db->query($sql)->fetchAll();

    $find = $db->prepare('SELECT id FROM miaradi_circuit_images WHERE circuit_id = ? AND image_path = ? LIMIT 1');
    $insert = $db->prepare('INSERT INTO miaradi_circuit_images (circuit_id, image_path, alt_text, image_role, sort_order, created_at, updated_at) VALUES (?, ?, ?, ?, ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)');

    $seen = [];
    $added = 0;
    $existing = 0;
    $invalid = 0;
    $order = 0;

    $add = static function (int $circuitId, mixed $rawUrl, mixed $alt, string $role) use (
        $db, $find, $insert, &$seen, &$added, &$existing, &$invalid, &$order
    ): void {
        if (is_array($rawUrl)) {
            $alt = $rawUrl['alt'] ?? $rawUrl['title'] ?? $alt;
            $rawUrl = $rawUrl['url'] ?? $rawUrl['src'] ?? $rawUrl['path'] ?? $rawUrl['file_path'] ?? '';
        }
        $url = trim((string)$rawUrl);
        if ($url === '') return;
        // Accept absolute URLs and project-relative file paths only.
        if (!preg_match('~^(https?://|//|/|assets/|uploads/|backend/public/)~i', $url)) {
            $invalid++;
            return;
        }
        $key = $circuitId . '|' . strtolower(rtrim($url, '/'));
        if (isset($seen[$key])) return;
        $seen[$key] = true;
        $find->execute([$circuitId, $url]);
        if ($find->fetchColumn()) {
            $existing++;
            $order++;
            return;
        }
        $insert->execute([$circuitId, $url, trim((string)$alt) ?: null, $role, $order++]);
        $added++;
    };

    foreach ($rows as $row) {
        $circuitId = (int)$row['circuit_id'];
        $title = trim((string)($row['title_fr'] ?? 'Madagascar en images'));
        $hero = trim((string)($row['hero_image'] ?? ''));
        if ($hero === '') $hero = trim((string)($row['image_path'] ?? ''));
        if ($hero !== '') $add($circuitId, $hero, $title, 'cover');

        $days = json_decode((string)($row['itinerary_json'] ?? ''), true);
        foreach (is_array($days) ? $days : [] as $dayIndex => $day) {
            if (!is_array($day)) continue;
            $dayTitle = trim((string)($day['title'] ?? $day['title_fr'] ?? $day['name'] ?? ($title . ' — étape ' . ($dayIndex + 1))));
            // Support both legacy "images" and "media" arrays and string URLs.
            foreach (['images', 'media'] as $collection) {
                foreach (is_array($day[$collection] ?? null) ? $day[$collection] : [] as $media) {
                    if (is_string($media)) $media = ['url' => $media];
                    if (!is_array($media)) continue;
                    $url = $media['url'] ?? $media['src'] ?? $media['path'] ?? $media['file_path'] ?? '';
                    $alt = $media['alt'] ?? $media['title'] ?? $dayTitle;
                    $role = preg_match('~\.(mp4|webm|ogg|mov)(?:[?#].*)?$~i', (string)$url) ? 'video' : 'gallery';
                    $add($circuitId, $url, $alt, $role);
                }
            }
        }
    }

    circuit_image_sync_json([
        'data' => [
            'circuits_scanned' => count($rows),
            'added' => $added,
            'already_present' => $existing,
            'invalid_paths_skipped' => $invalid,
        ],
        'message' => 'Synchronisation terminée. Les fichiers physiques ne sont pas déplacés : seuls leurs chemins et URL sont centralisés.'
    ]);
} catch (Throwable $e) {
    error_log('[miaradi-api] Circuit image sync failed: ' . $e->getMessage());
    circuit_image_sync_json(['error' => ['code' => 'circuit_image_sync_failed', 'message' => 'Impossible de synchroniser les médias des circuits. Vérifiez la structure de miaradi_circuit_images et les logs PHP.']], 503);
}
