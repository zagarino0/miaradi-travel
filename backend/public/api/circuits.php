<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/src/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function circuits_json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    echo json_encode(
        $payload,
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
    );
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    header('Allow: GET');
    circuits_json_response([
        'error' => [
            'code' => 'method_not_allowed',
            'message' => 'Only GET requests are supported.',
        ],
    ], 405);
}

$language = strtolower(trim((string) ($_GET['lang'] ?? 'fr')));
if (!in_array($language, ['fr', 'en'], true)) {
    circuits_json_response([
        'error' => [
            'code' => 'invalid_language',
            'message' => 'The lang parameter must be fr or en.',
        ],
    ], 400);
}

try {
    $statement = database_connection()->prepare(
        "SELECT
            c.id,
            c.slug,
            c.title_fr,
            c.title_en,
            c.summary_fr,
            c.summary_en,
            c.region,
            c.theme,
            c.duration_min,
            c.duration_max,
            c.duration_nights,
            COALESCE(NULLIF(cp.hero_image, ''), c.image_path) AS image_path,
            cp.itinerary_json,
            c.updated_at,
            COALESCE(request_stats.request_count, 0) AS request_count
         FROM miaradi_circuits AS c
         LEFT JOIN miaradi_circuit_pages AS cp
           ON cp.circuit_id = c.id AND cp.is_published = 1
         LEFT JOIN (
            SELECT circuit_id, COUNT(*) AS request_count
            FROM miaradi_quote_requests
            WHERE circuit_id IS NOT NULL
            GROUP BY circuit_id
         ) AS request_stats ON request_stats.circuit_id = c.id
         WHERE c.is_published = 1
         ORDER BY c.sort_order ASC, c.id ASC"
    );
    $statement->execute();

    $circuits = array_map(
        static function (array $row) use ($language): array {
            $rawItinerary = json_decode((string) ($row['itinerary_json'] ?? ''), true);
            $itinerary = [];
            foreach (is_array($rawItinerary) ? $rawItinerary : [] as $index => $day) {
                if (!is_array($day)) continue;
                $itinerary[] = [
                    'day' => (int) ($day['day'] ?? $day['dayNumber'] ?? $day['order'] ?? ($index + 1)),
                    'title' => trim((string) ($day['title'] ?? $day['title_fr'] ?? $day['name'] ?? '')),
                    'subtitle' => trim((string) ($day['subtitle'] ?? $day['subtitle_fr'] ?? '')),
                    'description' => trim((string) ($day['description'] ?? $day['description_fr'] ?? $day['summary'] ?? '')),
                    'overnight' => trim((string) ($day['overnight'] ?? $day['accommodation'] ?? '')),
                ];
            }
            usort($itinerary, static fn (array $a, array $b): int => $a['day'] <=> $b['day']);
            $title = $language === 'en' && !empty($row['title_en'])
                ? $row['title_en']
                : $row['title_fr'];
            $summary = $language === 'en' && !empty($row['summary_en'])
                ? $row['summary_en']
                : $row['summary_fr'];

            return [
                'id' => (int) $row['id'],
                'slug' => $row['slug'],
                'title' => $title,
                'summary' => $summary,
                'region' => $row['region'],
                'theme' => $row['theme'],
                'duration' => [
                    'min' => $row['duration_min'] === null ? null : (int) $row['duration_min'],
                    'max' => $row['duration_max'] === null ? null : (int) $row['duration_max'],
                    'nights' => $row['duration_nights'] === null ? null : (int) $row['duration_nights'],
                ],
                'image' => $row['image_path'],
                'itinerary' => $itinerary,
                'updatedAt' => $row['updated_at'],
                'requestCount' => (int) ($row['request_count'] ?? 0),
            ];
        },
        $statement->fetchAll()
    );

    circuits_json_response([
        'data' => $circuits,
        'meta' => [
            'count' => count($circuits),
            'language' => $language,
        ],
    ]);
} catch (Throwable $exception) {
    error_log('[miaradi-api] Public circuits endpoint failed: ' . $exception->getMessage());
    circuits_json_response([
        'error' => [
            'code' => 'circuits_unavailable',
            'message' => 'The circuit catalogue is temporarily unavailable.',
        ],
    ], 503);
}
