<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/src/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=60, stale-while-revalidate=300');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    header('Allow: GET');
    http_response_code(405);
    echo json_encode(['error' => ['code' => 'method_not_allowed', 'message' => 'Only GET requests are supported.']]);
    exit;
}

$lang = strtolower(trim((string)($_GET['lang'] ?? 'fr')));
if (!in_array($lang, ['fr', 'en'], true)) {
    http_response_code(400);
    echo json_encode(['error' => ['code' => 'invalid_language', 'message' => 'The lang parameter must be fr or en.']]);
    exit;
}
$circuitIdRaw = $_GET['circuit_id'] ?? null;
$circuitId = null;
if ($circuitIdRaw !== null && $circuitIdRaw !== '') {
    $circuitId = filter_var($circuitIdRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if (!$circuitId) {
        http_response_code(400);
        echo json_encode(['error' => ['code' => 'invalid_circuit_id', 'message' => 'circuit_id must be a positive integer.']]);
        exit;
    }
}

try {
    $db = database_connection();
    $items = [];
    $seen = [];

    $publicUrl = static function (mixed $value): ?string {
        $path = trim((string)$value);
        if ($path === '') return null;
        if (preg_match('~^(https?:)?//~i', $path) || str_starts_with($path, '/')) return $path;
        if (str_starts_with($path, 'backend/public/')) return $path;
        if (str_starts_with($path, 'assets/')) return $path;
        if (str_starts_with($path, 'uploads/')) return 'backend/public/' . $path;
        return $path;
    };

    $add = static function (array $item) use (&$items, &$seen, $publicUrl): void {
        $url = $publicUrl($item['url'] ?? $item['file_path'] ?? $item['path'] ?? '');
        if (!$url) return;
        $type = strtolower(trim((string)($item['type'] ?? $item['media_type'] ?? 'image')));
        if (!in_array($type, ['image', 'video'], true)) {
            $type = (preg_match('~\.(mp4|webm|ogg)(?:[?#].*)?$~i', $url)
                || preg_match('~(?:youtu\.be/|youtube(?:-nocookie)?\.com/|vimeo\.com/)~i', $url))
                ? 'video'
                : 'image';
        }
        $circuit = $item['circuit'] ?? null;
        $circuitKey = is_array($circuit) ? (string)($circuit['id'] ?? '') : '';
        $key = $circuitKey . '|' . strtolower(rtrim($url, '/'));
        if (isset($seen[$key])) return;
        $seen[$key] = true;
        $items[] = [
            'id' => $item['id'] ?? ('derived-' . substr(hash('sha256', $key), 0, 20)),
            'circuit' => $circuit,
            'region' => $item['region'] ?? null,
            'isHero' => (bool)($item['isHero'] ?? false),
            'isPublished' => true,
            'type' => $type,
            'source' => $item['source'] ?? 'itinerary',
            'title' => trim((string)($item['title'] ?? '')) ?: 'Madagascar en images',
            'description' => trim((string)($item['description'] ?? '')),
            'alt' => trim((string)($item['alt'] ?? $item['title'] ?? '')),
            'url' => $url,
            'thumbnail' => $publicUrl($item['thumbnail'] ?? '') ?: ($type === 'video' ? null : $url),
            'updatedAt' => $item['updatedAt'] ?? null,
        ];
    };

    // Canonical API: published gallery media plus published circuit covers and itinerary media.
    $gallerySql = "SELECT g.id, g.circuit_id, c.slug AS circuit_slug, c.title_fr AS circuit_title_fr,
                          c.title_en AS circuit_title_en, c.region AS circuit_region, g.region,
                          g.is_hero, g.media_type, g.source_type, g.title_fr, g.title_en,
                          g.description_fr, g.description_en, g.alt_text, g.file_path,
                          g.external_url, g.thumbnail_path, g.updated_at
                   FROM miaradi_gallery_items g
                   LEFT JOIN miaradi_circuits c ON c.id = g.circuit_id
                   WHERE g.is_published = 1";
    $galleryParams = [];
    if ($circuitId !== null) {
        $gallerySql .= ' AND g.circuit_id = :circuit_id';
        $galleryParams['circuit_id'] = $circuitId;
    }
    $gallerySql .= ' ORDER BY g.sort_order ASC, g.id ASC';
    $stmt = $db->prepare($gallerySql);
    $stmt->execute($galleryParams);
    foreach ($stmt->fetchAll() as $row) {
        $circuit = $row['circuit_id'] === null ? null : [
            'id' => (int)$row['circuit_id'],
            'slug' => $row['circuit_slug'],
            'title' => ($lang === 'en' && !empty($row['circuit_title_en'])) ? $row['circuit_title_en'] : $row['circuit_title_fr'],
        ];
        $add([
            'id' => (int)$row['id'],
            'circuit' => $circuit,
            'region' => $row['region'] ?: $row['circuit_region'],
            'isHero' => $row['is_hero'],
            'type' => $row['media_type'],
            'source' => $row['source_type'],
            'title' => ($lang === 'en' && !empty($row['title_en'])) ? $row['title_en'] : $row['title_fr'],
            'description' => ($lang === 'en' && !empty($row['description_en'])) ? $row['description_en'] : $row['description_fr'],
            'alt' => $row['alt_text'],
            'url' => $row['file_path'] ?: $row['external_url'],
            'thumbnail' => $row['thumbnail_path'] ?: $row['file_path'],
            'updatedAt' => $row['updated_at'],
        ]);
    }

    // Circuit covers and itinerary images are currently stored on circuit records/pages.
    $circuitSql = "SELECT c.id, c.slug, c.title_fr, c.title_en, c.summary_fr, c.summary_en,
                          c.region, c.image_path, p.hero_image, p.itinerary_json, p.updated_at AS page_updated_at
                   FROM miaradi_circuits c
                   LEFT JOIN miaradi_circuit_pages p ON p.circuit_id = c.id AND p.is_published = 1
                   WHERE c.is_published = 1";
    $circuitParams = [];
    if ($circuitId !== null) {
        $circuitSql .= ' AND c.id = :circuit_id';
        $circuitParams['circuit_id'] = $circuitId;
    }
    $circuitSql .= ' ORDER BY c.sort_order ASC, c.id ASC';
    $stmt = $db->prepare($circuitSql);
    $stmt->execute($circuitParams);
    foreach ($stmt->fetchAll() as $row) {
        $title = ($lang === 'en' && !empty($row['title_en'])) ? $row['title_en'] : $row['title_fr'];
        $summary = ($lang === 'en' && !empty($row['summary_en'])) ? $row['summary_en'] : ($row['summary_fr'] ?? '');
        $circuit = ['id' => (int)$row['id'], 'slug' => $row['slug'], 'title' => $title];
        $cover = trim((string)($row['hero_image'] ?? '')) ?: trim((string)($row['image_path'] ?? ''));
        if ($cover !== '') {
            $add([
                'id' => 'cover-' . (int)$row['id'],
                'circuit' => $circuit,
                'region' => $row['region'],
                'isHero' => true,
                'type' => 'image',
                'source' => 'circuit-cover',
                'title' => $title,
                'description' => $summary,
                'alt' => $title,
                'url' => $cover,
                'updatedAt' => $row['page_updated_at'] ?? null,
            ]);
        }
        $itinerary = json_decode((string)($row['itinerary_json'] ?? ''), true);
        foreach (is_array($itinerary) ? $itinerary : [] as $dayIndex => $day) {
            if (!is_array($day)) continue;
            $dayTitle = trim((string)($day['title'] ?? $day['title_fr'] ?? $day['name'] ?? ($title . ' — étape ' . ($dayIndex + 1))));
            $dayMedia = $day['images'] ?? $day['media'] ?? [];
            if (!is_array($dayMedia)) continue;
            foreach ($dayMedia as $mediaIndex => $media) {
                if (is_string($media)) $media = ['url' => $media];
                if (!is_array($media)) continue;
                $url = $media['url'] ?? $media['src'] ?? $media['path'] ?? $media['file_path'] ?? '';
                $mediaTitle = trim((string)($media['title'] ?? $media['alt'] ?? $dayTitle));
                $add([
                    'id' => $media['id'] ?? ('itinerary-' . (int)$row['id'] . '-' . $dayIndex . '-' . $mediaIndex),
                    'circuit' => $circuit,
                    'region' => $row['region'],
                    'type' => $media['type'] ?? $media['media_type'] ?? 'image',
                    'source' => 'itinerary',
                    'title' => $mediaTitle ?: $dayTitle,
                    'description' => $media['description'] ?? $dayTitle,
                    'alt' => $media['alt'] ?? $mediaTitle,
                    'url' => $url,
                    'thumbnail' => $media['thumbnail'] ?? $media['thumbnail_url'] ?? $url,
                    'updatedAt' => $row['page_updated_at'] ?? null,
                ]);
            }
        }
    }

    echo json_encode([
        'data' => $items,
        'meta' => [
            'count' => count($items),
            'images' => count(array_filter($items, static fn(array $item): bool => $item['type'] === 'image')),
            'videos' => count(array_filter($items, static fn(array $item): bool => $item['type'] === 'video')),
            'language' => $lang,
            'circuit_id' => $circuitId,
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
} catch (Throwable $e) {
    error_log('[miaradi-api] Unified media read failed: ' . $e->getMessage());
    http_response_code(503);
    echo json_encode(['error' => ['code' => 'media_unavailable', 'message' => 'Les médias sont temporairement indisponibles.']], JSON_UNESCAPED_UNICODE);
}
