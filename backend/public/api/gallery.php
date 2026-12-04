<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=60, stale-while-revalidate=300');
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    header('Allow: GET');
    http_response_code(405);
    echo json_encode(['error'=>['code'=>'method_not_allowed','message'=>'Only GET requests are supported.']]);
    exit;
}
$lang=strtolower(trim((string)($_GET['lang'] ?? 'fr')));
if (!in_array($lang,['fr','en'],true)) {
    http_response_code(400);
    echo json_encode(['error'=>['code'=>'invalid_language','message'=>'The lang parameter must be fr or en.']]);
    exit;
}
try {
    // Public gallery: include every published image across all circuits by default.
    // Unpublished media remain available only through the authenticated admin API.
    $sql="SELECT g.id,g.circuit_id,c.slug AS circuit_slug,c.title_fr AS circuit_title_fr,c.title_en AS circuit_title_en,g.region,g.is_hero,g.media_type,g.source_type,g.title_fr,g.title_en,g.description_fr,g.description_en,g.alt_text,g.file_path,g.external_url,g.thumbnail_path,g.sort_order,g.updated_at,g.is_published FROM miaradi_gallery_items g LEFT JOIN miaradi_circuits c ON c.id=g.circuit_id WHERE g.is_published=1";
    $params=[];
    $circuitIdRaw=$_GET['circuit_id'] ?? null;
    if ($circuitIdRaw !== null && $circuitIdRaw !== '') {
        $circuitId=filter_var($circuitIdRaw,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
        if (!$circuitId) { http_response_code(400); echo json_encode(['error'=>['code'=>'invalid_circuit_id','message'=>'circuit_id must be a positive integer.']]); exit; }
        $sql.=' AND g.circuit_id=:circuit_id'; $params['circuit_id']=$circuitId;
    }
    $regionRaw = trim((string)($_GET['region'] ?? ''));
    if ($regionRaw !== '') {
        if (mb_strlen($regionRaw) > 80) { http_response_code(400); echo json_encode(['error'=>['code'=>'invalid_region','message'=>'region is too long.']]); exit; }
        $sql .= ' AND g.region = :region';
        $params['region'] = $regionRaw;
    }
    $sql.=' ORDER BY g.sort_order ASC,g.id DESC';
    $stmt=database_connection()->prepare($sql);
    $stmt->execute($params);
    $publicRoot = rtrim(dirname(dirname((string)($_SERVER['SCRIPT_NAME'] ?? '/api/gallery.php'))), '/');
    $publicMediaUrl = static function (?string $value) use ($publicRoot): ?string {
        $path = trim((string)$value);
        if ($path === '') return null;
        if (preg_match('~^(https?:)?//~i', $path) || str_starts_with($path, '/')) return $path;
        if (str_starts_with($path, 'backend/public/')) return $path;
        if (str_starts_with($path, 'assets/')) return $path;
        if (str_starts_with($path, 'uploads/')) return ($publicRoot !== '' ? $publicRoot : '') . '/' . $path;
        return ($publicRoot !== '' ? $publicRoot : '') . '/' . ltrim($path, '/');
    };
    $items=array_map(static function(array $r) use ($lang, $publicMediaUrl): array {
        $fileUrl = $publicMediaUrl($r['file_path'] ?? null);
        $thumbnailUrl = $publicMediaUrl($r['thumbnail_path'] ?? null);
        return [
            'id'=>(int)$r['id'],
            'circuit'=> $r['circuit_id'] === null ? null : ['id'=>(int)$r['circuit_id'],'slug'=>$r['circuit_slug'],'title'=>($lang==='en' && !empty($r['circuit_title_en']))?$r['circuit_title_en']:$r['circuit_title_fr']],
            'region'=>$r['region'] ?? null,
            'isHero'=>(bool)($r['is_hero'] ?? false),
            'isPublished'=>(bool)($r['is_published'] ?? false),
            'type'=>$r['media_type'],
            'source'=>$r['source_type'],
            'title'=>($lang==='en' && !empty($r['title_en']))?$r['title_en']:$r['title_fr'],
            'description'=>($lang==='en' && !empty($r['description_en']))?$r['description_en']:$r['description_fr'],
            'alt'=>$r['alt_text'],
            'url'=>$fileUrl ?: ($r['external_url'] ?: null),
            'thumbnail'=>$thumbnailUrl ?: $fileUrl,
            'updatedAt'=>$r['updated_at']
        ];
    },$stmt->fetchAll());
    // Include the canonical registry populated from detailed circuit pages.
    // This makes legacy URL/path media visible in the mosaic without moving physical files.
    $centralSql = "SELECT ci.id, ci.circuit_id, ci.image_path, ci.alt_text, ci.image_role, ci.sort_order,
                          c.slug AS circuit_slug, c.title_fr AS circuit_title_fr, c.title_en AS circuit_title_en,
                          c.region AS circuit_region, p.is_published AS page_is_published
                   FROM miaradi_circuit_images ci
                   INNER JOIN miaradi_circuits c ON c.id = ci.circuit_id
                   LEFT JOIN miaradi_circuit_pages p ON p.circuit_id = c.id
                   WHERE c.is_published = 1 AND (p.id IS NULL OR p.is_published = 1)
                   ORDER BY ci.sort_order ASC, ci.id ASC";
    $centralParams = [];
    if (isset($circuitId) && $circuitId) {
        $centralSql = str_replace('WHERE c.is_published = 1 AND (p.id IS NULL OR p.is_published = 1)', 'WHERE c.is_published = 1 AND (p.id IS NULL OR p.is_published = 1) AND ci.circuit_id = :central_circuit_id', $centralSql);
        $centralParams['central_circuit_id'] = $circuitId;
    }
    if (!empty($regionRaw)) {
        $centralSql = str_replace('ORDER BY ci.sort_order ASC, ci.id ASC', 'AND c.region = :central_region ORDER BY ci.sort_order ASC, ci.id ASC', $centralSql);
        $centralParams['central_region'] = $regionRaw;
    }
    $centralStmt = database_connection()->prepare($centralSql);
    $centralStmt->execute($centralParams);
    $centralRows = $centralStmt->fetchAll();
    $knownUrls = [];
    foreach ($items as $item) {
        if (!empty($item['url'])) $knownUrls[strtolower(rtrim((string)$item['url'], '/'))] = true;
    }
    $centralRoot = rtrim(dirname(dirname((string)($_SERVER['SCRIPT_NAME'] ?? '/api/gallery.php'))), '/');
    foreach ($centralRows as $r) {
        $path = trim((string)($r['image_path'] ?? ''));
        if ($path === '') continue;
        if (!preg_match('~^(https?:)?//|^/~i', $path)) {
            if (str_starts_with($path, 'backend/public/')) {
                // already web-root relative
            } elseif (str_starts_with($path, 'assets/')) {
                // assets are served from the site root
            } elseif (str_starts_with($path, 'uploads/')) {
                $path = ($centralRoot !== '' ? $centralRoot : '') . '/' . $path;
            } else {
                $path = ($centralRoot !== '' ? $centralRoot : '') . '/' . ltrim($path, '/');
            }
        }
        $key = strtolower(rtrim($path, '/'));
        if (isset($knownUrls[$key])) continue;
        $knownUrls[$key] = true;
        $title = ($lang === 'en' && !empty($r['circuit_title_en'])) ? $r['circuit_title_en'] : ($r['circuit_title_fr'] ?? 'Madagascar en images');
        $role = strtolower((string)($r['image_role'] ?? 'gallery'));
        $isVideo = $role === 'video' || preg_match('~\\.(mp4|webm|ogg|mov)(?:[?#].*)?$~i', $path)
            || preg_match('~(?:youtu\\.be/|youtube(?:-nocookie)?\\.com/|vimeo\\.com/)~i', $path);
        $items[] = [
            'id' => 'circuit-image-' . (int)$r['id'],
            'circuit' => ['id' => (int)$r['circuit_id'], 'slug' => $r['circuit_slug'], 'title' => $title],
            'region' => $r['circuit_region'] ?? null,
            'isHero' => $role === 'cover',
            'isPublished' => true,
            'type' => $isVideo ? 'video' : 'image',
            'source' => 'circuit-page',
            'title' => $r['alt_text'] ?: $title,
            'description' => '',
            'alt' => $r['alt_text'] ?: $title,
            'url' => $path,
            'thumbnail' => $path,
            'updatedAt' => null,
        ];
    }
    $items = array_values($items);
    echo json_encode(['data'=>$items,'meta'=>['count'=>count($items),'language'=>$lang]],JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);
} catch (Throwable $e) {
    error_log('[miaradi-api] Public gallery read failed: '.$e->getMessage());
    http_response_code(503);
    echo json_encode(['error'=>['code'=>'gallery_unavailable','message'=>'The gallery is temporarily unavailable.']]);
}
