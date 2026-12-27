<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/src/http.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
api_require_role('super_admin', 'manager', 'editor');

$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
$uploadDir = dirname(__DIR__, 2) . '/uploads/gallery';
$publicPrefix = '../uploads/gallery/';

function gallery_text(array $input, string $key, int $max, bool $required = false): ?string {
    return api_clean_text($input[$key] ?? null, $max, $required);
}
function gallery_external(string $url): array {
    $parts = parse_url($url);
    if (!$parts || empty($parts['scheme']) || strtolower($parts['scheme']) !== 'https' || empty($parts['host'])) {
        api_json(['error'=>['code'=>'invalid_video_url','message'=>'Use a valid HTTPS YouTube or Vimeo URL.']], 422);
    }
    $host = strtolower($parts['host']);
    $path = trim((string)($parts['path'] ?? ''), '/');
    $id = null;
    if (in_array($host, ['youtube.com','www.youtube.com','m.youtube.com','youtu.be','www.youtu.be','youtube-nocookie.com','www.youtube-nocookie.com'], true)) {
        if ($host === 'youtu.be' || $host === 'www.youtu.be') $id = explode('/', $path)[0] ?? null;
        else { parse_str((string)($parts['query'] ?? ''), $query); $id = $query['v'] ?? null; }
        if (!$id && preg_match('~^(?:embed|shorts|live)/([A-Za-z0-9_-]{6,20})$~', $path, $m)) $id = $m[1];
        if (!is_string($id) || !preg_match('/^[A-Za-z0-9_-]{6,20}$/', $id)) {
            api_json(['error'=>['code'=>'invalid_video_url','message'=>'The YouTube URL does not contain a valid video ID.']], 422);
        }
        return ['source_type'=>'youtube','external_url'=>'https://www.youtube-nocookie.com/embed/'.$id,'thumbnail_path'=>'https://i.ytimg.com/vi/'.$id.'/hqdefault.jpg'];
    }
    if (in_array($host, ['vimeo.com','www.vimeo.com','player.vimeo.com'], true)) {
        if (preg_match('/(?:video\/)?([0-9]{5,15})$/', $path, $m)) $id = $m[1];
        if (!$id) api_json(['error'=>['code'=>'invalid_video_url','message'=>'The Vimeo URL does not contain a valid video ID.']], 422);
        return ['source_type'=>'vimeo','external_url'=>'https://player.vimeo.com/video/'.$id,'thumbnail_path'=>null];
    }
    api_json(['error'=>['code'=>'unsupported_video_host','message'=>'Only YouTube and Vimeo links are supported.']], 422);
}

if ($method === 'GET') {
    try {
        $pdo = database_connection();
        $pdo->exec("CREATE TABLE IF NOT EXISTS miaradi_gallery_trash (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            original_id BIGINT UNSIGNED NOT NULL,
            payload_json LONGTEXT NOT NULL,
            deleted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            KEY idx_gallery_trash_deleted_at (deleted_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        if (($_GET['view'] ?? '') === 'trash') {
            $trash = $pdo->query('SELECT id, original_id, payload_json, deleted_at FROM miaradi_gallery_trash ORDER BY deleted_at DESC, id DESC')->fetchAll();
            $data = [];
            foreach ($trash as $entry) {
                $item = json_decode((string)$entry['payload_json'], true);
                if (!is_array($item)) continue;
                $item['id'] = (int)$entry['id'];
                $item['trash_id'] = (int)$entry['id'];
                $item['original_id'] = (int)$entry['original_id'];
                $item['deleted_at'] = $entry['deleted_at'];
                $item['is_managed'] = true;
                $item['is_trashed'] = true;
                $item['circuit_title_fr'] = null;
                $data[] = $item;
            }
            api_json(['data'=>$data, 'view'=>'trash']);
        }
        $rows = $pdo->query('SELECT g.*, c.slug AS circuit_slug, c.title_fr AS circuit_title_fr FROM miaradi_gallery_items g LEFT JOIN miaradi_circuits c ON c.id = g.circuit_id ORDER BY g.sort_order ASC, g.id DESC')->fetchAll();
        foreach ($rows as &$row) {
            $row['id']=(int)$row['id'];
            $row['circuit_id']=$row['circuit_id'] === null ? null : (int)$row['circuit_id'];
            $row['is_published']=(bool)$row['is_published'];
            $row['is_hero']=(bool)$row['is_hero'];
            $row['sort_order']=(int)$row['sort_order'];
            $row['is_managed'] = true;
        }
        unset($row);

        // Show published circuit imagery in the admin library without copying it
        // into miaradi_gallery_items. Derived records are read-only in the UI.
        $derivedSeen = [];
        foreach ($rows as $existingRow) {
            $existingPath = trim((string)($existingRow['file_path'] ?? ''));
            if ($existingPath !== '') {
                $derivedSeen[(string)($existingRow['circuit_id'] ?? '') . '|' . strtolower(rtrim($existingPath, '/'))] = true;
            }
        }
        $addDerived = static function (array $item) use (&$rows, &$derivedSeen): void {
            $path = trim((string)($item['file_path'] ?? ''));
            if ($path === '') return;
            $key = (string)($item['circuit_id'] ?? '') . '|' . strtolower(rtrim($path, '/'));
            if (isset($derivedSeen[$key])) return;
            $derivedSeen[$key] = true;
            $rows[] = [
                'id' => 'derived-' . substr(hash('sha256', $key), 0, 20),
                'circuit_id' => isset($item['circuit_id']) ? (int)$item['circuit_id'] : null,
                'circuit_slug' => $item['circuit_slug'] ?? null,
                'circuit_title_fr' => $item['circuit_title_fr'] ?? null,
                'region' => $item['region'] ?? null,
                'media_type' => 'image',
                'source_type' => $item['source_type'] ?? 'circuit-cover',
                'title_fr' => trim((string)($item['title_fr'] ?? '')) ?: 'Image de circuit',
                'title_en' => $item['title_en'] ?? null,
                'description_fr' => $item['description_fr'] ?? null,
                'description_en' => $item['description_en'] ?? null,
                'alt_text' => $item['alt_text'] ?? ($item['title_fr'] ?? ''),
                'file_path' => $path,
                'external_url' => null,
                'thumbnail_path' => $item['thumbnail_path'] ?? $path,
                'is_published' => true,
                'is_hero' => !empty($item['is_hero']),
                'sort_order' => (int)($item['sort_order'] ?? 0),
                'updated_at' => $item['updated_at'] ?? null,
                'is_managed' => false,
                'source_circuit_id' => (int)($item['source_circuit_id'] ?? $item['circuit_id'] ?? 0),
                'source_day_index' => $item['source_day_index'] ?? null,
                'source_media_index' => $item['source_media_index'] ?? null,
            ];
        };

        $derivedSql = "SELECT c.id AS circuit_id, c.slug AS circuit_slug, c.title_fr AS circuit_title_fr,
                              c.title_en AS circuit_title_en, c.region, c.image_path,
                              p.hero_image, p.itinerary_json, p.updated_at
                       FROM miaradi_circuits c
                       LEFT JOIN miaradi_circuit_pages p ON p.circuit_id = c.id AND p.is_published = 1
                       WHERE c.is_published = 1
                       ORDER BY c.sort_order ASC, c.id ASC";
        foreach ($pdo->query($derivedSql)->fetchAll() as $circuit) {
            $title = trim((string)($circuit['circuit_title_fr'] ?? '')) ?: 'Image de circuit';
            $hasPageHero = trim((string)($circuit['hero_image'] ?? '')) !== '';
            $cover = $hasPageHero ? trim((string)$circuit['hero_image']) : trim((string)($circuit['image_path'] ?? ''));
            if ($cover !== '') {
                $addDerived([
                    'circuit_id' => $circuit['circuit_id'], 'circuit_slug' => $circuit['circuit_slug'],
                    'circuit_title_fr' => $title, 'title_fr' => $title, 'region' => $circuit['region'],
                    'file_path' => $cover, 'source_type' => $hasPageHero ? 'circuit-page-hero' : 'circuit-cover', 'is_hero' => true,
                    'source_circuit_id' => $circuit['circuit_id'],
                    'updated_at' => $circuit['updated_at'] ?? null,
                ]);
            }
            $itinerary = json_decode((string)($circuit['itinerary_json'] ?? ''), true);
            foreach (is_array($itinerary) ? $itinerary : [] as $dayIndex => $day) {
                if (!is_array($day)) continue;
                $dayTitle = trim((string)($day['title'] ?? $day['title_fr'] ?? $day['name'] ?? ($title . ' — étape ' . ($dayIndex + 1))));
                $mediaList = $day['images'] ?? $day['media'] ?? [];
                if (!is_array($mediaList)) continue;
                foreach ($mediaList as $mediaIndex => $media) {
                    if (is_string($media)) $media = ['url' => $media];
                    if (!is_array($media)) continue;
                    $path = $media['url'] ?? $media['src'] ?? $media['path'] ?? $media['file_path'] ?? '';
                    $mediaType = strtolower((string)($media['type'] ?? $media['media_type'] ?? 'image'));
                    if ($mediaType !== 'image') continue;
                    $mediaTitle = trim((string)($media['title'] ?? $media['alt'] ?? $dayTitle));
                    $addDerived([
                        'circuit_id' => $circuit['circuit_id'], 'circuit_slug' => $circuit['circuit_slug'],
                        'circuit_title_fr' => $title, 'title_fr' => $mediaTitle ?: $dayTitle,
                        'region' => $circuit['region'], 'file_path' => $path,
                        'thumbnail_path' => $media['thumbnail'] ?? $media['thumbnail_url'] ?? $path,
                        'source_type' => 'itinerary', 'is_hero' => false,
                        'source_circuit_id' => $circuit['circuit_id'], 'source_day_index' => $dayIndex,
                        'source_media_index' => $mediaIndex,
                        'alt_text' => $media['alt'] ?? $mediaTitle,
                        'updated_at' => $circuit['updated_at'] ?? null,
                    ]);
                }
            }
        }
        $circuits = $pdo->query('SELECT id, slug, title_fr, title_en, is_published FROM miaradi_circuits ORDER BY sort_order ASC, id ASC')->fetchAll();
        foreach ($circuits as &$circuit) { $circuit['id']=(int)$circuit['id']; $circuit['is_published']=(bool)$circuit['is_published']; }
        unset($circuit);
        $regions = $pdo->query("SELECT option_value, option_label FROM miaradi_filter_options WHERE option_type='region' AND is_active=1 ORDER BY sort_order ASC, option_label ASC")->fetchAll();
        api_json(['data'=>$rows, 'circuits'=>$circuits, 'regions'=>$regions]);
    } catch (Throwable $e) {
        error_log('[miaradi-api] Admin gallery read failed: '.$e->getMessage());
        api_json(['error'=>['code'=>'gallery_unavailable','message'=>'Gallery items could not be loaded.']],503);
    }
}
if (!in_array($method, ['POST','PATCH','DELETE'], true)) {
    header('Allow: GET, POST, PATCH, DELETE');
    api_json(['error'=>['code'=>'method_not_allowed','message'=>'HTTP method not allowed.']],405);
}
api_require_csrf();

try {
    $pdo = database_connection();
    if ($method === 'PATCH') {
        $input = isset($_FILES['media']) ? $_POST : api_read_json();
        $sourceType = (string)($input['source_type'] ?? '');
        if (in_array($sourceType, ['circuit-cover','circuit-page-hero','itinerary'], true)) {
            $circuitId = filter_var($input['source_circuit_id'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
            $uploadedPath = null;
            if (isset($_FILES['media']) && is_array($_FILES['media'])) {
                $file = $_FILES['media'];
                if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                    api_json(['error'=>['code'=>'upload_failed','message'=>'Le fichier n’a pas pu être transféré. Vérifiez les limites PHP.']],422);
                }
                $tmp = (string)($file['tmp_name'] ?? '');
                $size = (int)($file['size'] ?? 0);
                if ($size < 1 || $size > 10 * 1024 * 1024) api_json(['error'=>['code'=>'file_size_invalid','message'=>'L’image doit peser 10 Mo maximum.']],422);
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = is_uploaded_file($tmp) ? $finfo->file($tmp) : false;
                $extensions = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
                if (!is_string($mime) || !isset($extensions[$mime]) || @getimagesize($tmp) === false) {
                    api_json(['error'=>['code'=>'invalid_file_type','message'=>'Utilisez une image JPG, PNG ou WebP valide.']],422);
                }
                if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) throw new RuntimeException('Unable to create gallery upload directory.');
                $filename = bin2hex(random_bytes(18)).'.'.$extensions[$mime];
                if (!move_uploaded_file($tmp, $uploadDir.'/'.$filename)) throw new RuntimeException('Unable to store uploaded image.');
                $uploadedPath = 'uploads/gallery/'.$filename;
            }
            $newPath = $uploadedPath ?? gallery_text($input, 'file_path', 1000, true);
            if (!$circuitId || !$newPath || (!$uploadedPath && !preg_match('~^(https?://|/|assets/|uploads/|backend/public/)~i', $newPath))) {
                api_json(['error'=>['code'=>'invalid_source','message'=>'Choisissez une image ou indiquez un chemin valide.']],422);
            }
            $pdo->beginTransaction();
            try {
                if ($sourceType === 'circuit-cover') {
                    $stmt = $pdo->prepare('UPDATE miaradi_circuits SET image_path = :path WHERE id = :id');
                    $stmt->execute(['path'=>$newPath,'id'=>$circuitId]);
                } elseif ($sourceType === 'circuit-page-hero') {
                    $stmt = $pdo->prepare('UPDATE miaradi_circuit_pages SET hero_image = :path WHERE circuit_id = :id');
                    $stmt->execute(['path'=>$newPath,'id'=>$circuitId]);
                } else {
                    $dayIndex = filter_var($input['source_day_index'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>0]]);
                    $mediaIndex = filter_var($input['source_media_index'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>0]]);
                    if ($dayIndex === false || $mediaIndex === false) api_json(['error'=>['code'=>'invalid_source','message'=>'La journée ou l’image source est invalide.']],422);
                    $stmt = $pdo->prepare('SELECT itinerary_json FROM miaradi_circuit_pages WHERE circuit_id = :id FOR UPDATE');
                    $stmt->execute(['id'=>$circuitId]); $json = $stmt->fetchColumn();
                    $days = is_string($json) ? json_decode($json, true) : null;
                    if (!is_array($days) || !isset($days[$dayIndex]) || !is_array($days[$dayIndex])) {
                        $pdo->rollBack(); api_json(['error'=>['code'=>'source_not_found','message'=>'La journée source est introuvable.']],404);
                    }
                    $listKey = isset($days[$dayIndex]['images']) && is_array($days[$dayIndex]['images']) ? 'images' : 'media';
                    if (!isset($days[$dayIndex][$listKey]) || !is_array($days[$dayIndex][$listKey]) || !array_key_exists($mediaIndex, $days[$dayIndex][$listKey])) {
                        $pdo->rollBack(); api_json(['error'=>['code'=>'source_not_found','message'=>'L’image source est introuvable.']],404);
                    }
                    $media = $days[$dayIndex][$listKey][$mediaIndex];
                    if (is_string($media)) $days[$dayIndex][$listKey][$mediaIndex] = $newPath;
                    elseif (is_array($media)) {
                        $key = array_key_exists('url',$media) ? 'url' : (array_key_exists('src',$media) ? 'src' : (array_key_exists('path',$media) ? 'path' : 'file_path'));
                        $media[$key] = $newPath;
                        foreach (['thumbnail','thumbnail_url'] as $thumbKey) if (isset($media[$thumbKey])) $media[$thumbKey] = $newPath;
                        $days[$dayIndex][$listKey][$mediaIndex] = $media;
                    } else {
                        $pdo->rollBack(); api_json(['error'=>['code'=>'source_not_found','message'=>'Le format de l’image source n’est pas reconnu.']],422);
                    }
                    $stmt = $pdo->prepare('UPDATE miaradi_circuit_pages SET itinerary_json = :json WHERE circuit_id = :id');
                    $stmt->execute(['json'=>json_encode($days,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR),'id'=>$circuitId]);
                }
                if ($stmt->rowCount() === 0) {
                    $check = $pdo->prepare($sourceType === 'circuit-cover' ? 'SELECT id FROM miaradi_circuits WHERE id=?' : 'SELECT id FROM miaradi_circuit_pages WHERE circuit_id=?');
                    $check->execute([$circuitId]);
                    if (!$check->fetchColumn()) { $pdo->rollBack(); api_json(['error'=>['code'=>'source_not_found','message'=>'La source du média est introuvable.']],404); }
                }
                $pdo->commit();
            } catch (Throwable $e) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                throw $e;
            }
            api_json(['data'=>['saved'=>true,'source_type'=>$sourceType,'circuit_id'=>(int)$circuitId]]);
        }
    }
    $pdo->exec("CREATE TABLE IF NOT EXISTS miaradi_gallery_trash (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        original_id BIGINT UNSIGNED NOT NULL,
        payload_json LONGTEXT NOT NULL,
        deleted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        KEY idx_gallery_trash_deleted_at (deleted_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    if ($method === 'DELETE') {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
        if (!$id) api_json(['error'=>['code'=>'invalid_id','message'=>'A valid media ID is required.']],422);
        $stmt=$pdo->prepare('SELECT * FROM miaradi_gallery_items WHERE id=:id');
        $stmt->execute(['id'=>$id]); $row=$stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) api_json(['error'=>['code'=>'not_found','message'=>'Media item not found.']],404);
        $pdo->beginTransaction();
        try {
            $save=$pdo->prepare('INSERT INTO miaradi_gallery_trash (original_id,payload_json) VALUES (:id,:payload)');
            $save->execute(['id'=>$id,'payload'=>json_encode($row,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)]);
            $pdo->prepare('DELETE FROM miaradi_gallery_items WHERE id=:id')->execute(['id'=>$id]);
            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
        api_json(['data'=>['deleted'=>true,'soft_deleted'=>true]]);
    }
    if ($method === 'POST') {
        $actionInput = isset($_FILES['media']) ? $_POST : api_read_json();
        $action = (string)($actionInput['action'] ?? '');
        if (in_array($action, ['restore','purge'], true)) {
            $trashId = filter_var($actionInput['trash_id'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
            if (!$trashId) api_json(['error'=>['code'=>'invalid_id','message'=>'Un identifiant de corbeille valide est requis.']],422);
            $stmt=$pdo->prepare('SELECT * FROM miaradi_gallery_trash WHERE id=:id');
            $stmt->execute(['id'=>$trashId]); $entry=$stmt->fetch(PDO::FETCH_ASSOC);
            if (!$entry) api_json(['error'=>['code'=>'not_found','message'=>'Élément introuvable dans la corbeille.']],404);
            if ($action === 'restore') {
                $item=json_decode((string)$entry['payload_json'],true);
                if (!is_array($item)) api_json(['error'=>['code'=>'invalid_trash_payload','message'=>'Les données de cet élément sont illisibles.']],409);
                $columns=['circuit_id','region','media_type','source_type','title_fr','title_en','description_fr','description_en','alt_text','file_path','external_url','thumbnail_path','is_published','is_hero','sort_order'];
                $params=[]; foreach($columns as $column) $params[$column]=$item[$column]??null;
                $insert=$pdo->prepare('INSERT INTO miaradi_gallery_items ('.implode(',',$columns).') VALUES (:'.implode(',:',$columns).')');
                $pdo->beginTransaction();
                try {
                    $insert->execute($params);
                    $pdo->prepare('DELETE FROM miaradi_gallery_trash WHERE id=:id')->execute(['id'=>$trashId]);
                    $pdo->commit();
                } catch(Throwable $e) {
                    if($pdo->inTransaction())$pdo->rollBack();
                    throw $e;
                }
                api_json(['data'=>['restored'=>true]]);
            }
            $item=json_decode((string)$entry['payload_json'],true);
            $filePath=is_array($item)?(string)($item['file_path']??''):'';
            $pdo->prepare('DELETE FROM miaradi_gallery_trash WHERE id=:id')->execute(['id'=>$trashId]);
            if ($filePath !== '' && !preg_match('~^https?://~i',$filePath)) {
                $base=realpath($uploadDir);
                $candidate=dirname(__DIR__,2).'/'.ltrim($filePath,'/');
                $file=realpath($candidate);
                if ($base && $file && str_starts_with($file,$base.DIRECTORY_SEPARATOR) && is_file($file)) {
                    $used=$pdo->prepare('SELECT COUNT(*) FROM miaradi_gallery_items WHERE file_path=:path OR thumbnail_path=:path');
                    $used->execute(['path'=>$filePath]);
                    $activeCount=(int)$used->fetchColumn();
                    $trashUse=$pdo->prepare('SELECT COUNT(*) FROM miaradi_gallery_trash WHERE payload_json LIKE :needle');
                    $trashUse->execute(['needle'=>'%'.str_replace(['%','_'],['\\%','\\_'],$filePath).'%']);
                    $trashCount=(int)$trashUse->fetchColumn();
                    $sourceCount=0;
                    foreach ([
                        'SELECT COUNT(*) FROM miaradi_circuits WHERE image_path = ?',
                        'SELECT COUNT(*) FROM miaradi_circuit_pages WHERE hero_image = ?',
                        'SELECT COUNT(*) FROM miaradi_circuit_pages WHERE itinerary_json LIKE ?'
                    ] as $sql) {
                        $sourceCheck=$pdo->prepare($sql);
                        $sourceCheck->execute([str_contains($sql,'itinerary_json') ? '%'.$filePath.'%' : $filePath]);
                        $sourceCount+=(int)$sourceCheck->fetchColumn();
                    }
                    if($activeCount===0 && $trashCount===0 && $sourceCount===0) @unlink($file);
                }
            }
            api_json(['data'=>['purged'=>true]]);
        }
    }

    $isUpload = $method === 'POST' && isset($_FILES['media']);
    $input = $isUpload ? $_POST : api_read_json();
    $id = null;
    if ($method === 'PATCH') {
        $id=filter_var($input['id'] ?? null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
        if (!$id) api_json(['error'=>['code'=>'invalid_id','message'=>'A valid media ID is required.']],422);
    }
    $type = (string)($input['media_type'] ?? 'image');
    if (!in_array($type,['image','video'],true)) api_json(['error'=>['code'=>'validation_error','message'=>'Media type is invalid.']],422);
    $titleFr=gallery_text($input,'title_fr',200,true);
    $titleEn=gallery_text($input,'title_en',200);
    $descriptionFr=gallery_text($input,'description_fr',10000);
    $descriptionEn=gallery_text($input,'description_en',10000);
    $altText=gallery_text($input,'alt_text',250);
    $region = gallery_text($input, 'region', 80);
    $region = $region === '' ? null : $region;
    if ($region !== null) {
        $checkRegion = $pdo->prepare("SELECT option_value FROM miaradi_filter_options WHERE option_type='region' AND is_active=1 AND (option_value=:value OR option_label=:label) LIMIT 1");
        $checkRegion->execute(['value'=>$region, 'label'=>$region]);
        $regionRow = $checkRegion->fetch();
        if (!$regionRow) api_json(['error'=>['code'=>'region_not_found','message'=>'Choose an active region from catalogue settings.']],422);
        $region = (string)$regionRow['option_value'];
    }
    $circuitIdRaw = $input['circuit_id'] ?? null;
    $circuitId = ($circuitIdRaw === null || $circuitIdRaw === '') ? null : filter_var($circuitIdRaw, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
    if ($circuitIdRaw !== null && $circuitIdRaw !== '' && !$circuitId) api_json(['error'=>['code'=>'validation_error','message'=>'The selected circuit is invalid.']],422);
    if ($circuitId !== null) { $checkCircuit=$pdo->prepare('SELECT id FROM miaradi_circuits WHERE id=:id'); $checkCircuit->execute(['id'=>$circuitId]); if (!$checkCircuit->fetch()) api_json(['error'=>['code'=>'circuit_not_found','message'=>'The selected circuit does not exist.']],422); }
    $published = filter_var($input['is_published'] ?? false, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
    $isHero = $type === 'image' && filter_var($input['is_hero'] ?? false, FILTER_VALIDATE_BOOLEAN);
    $sortOrder = filter_var($input['sort_order'] ?? '0', FILTER_VALIDATE_INT);
    if ($published === null || $sortOrder === false || $sortOrder < -100000 || $sortOrder > 100000) api_json(['error'=>['code'=>'validation_error','message'=>'Publication or display order is invalid.']],422);

    $source='upload'; $filePath=null; $externalUrl=null; $thumbnail=null;
    if ($isUpload) {
        if ($_FILES['media']['error'] !== UPLOAD_ERR_OK) api_json(['error'=>['code'=>'upload_failed','message'=>'The file could not be uploaded. Check PHP upload limits.']],422);
        $tmp=$_FILES['media']['tmp_name']; $size=(int)$_FILES['media']['size'];
        if ($size < 1 || $size > ($type === 'image' ? 10*1024*1024 : 100*1024*1024)) api_json(['error'=>['code'=>'file_size_invalid','message'=>$type==='image'?'Images must be 10 MB or smaller.':'Videos must be 100 MB or smaller.']],422);
        $finfo=new finfo(FILEINFO_MIME_TYPE); $mime=$finfo->file($tmp);
        $allowedImages=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
        $allowedVideos=['video/mp4'=>'mp4','video/webm'=>'webm'];
        $allowed=$type==='image'?$allowedImages:$allowedVideos;
        if (!is_string($mime) || !isset($allowed[$mime])) api_json(['error'=>['code'=>'invalid_file_type','message'=>$type==='image'?'Use a JPG, PNG or WebP image.':'Use an MP4 or WebM video.']],422);
        if ($type==='image' && @getimagesize($tmp) === false) api_json(['error'=>['code'=>'invalid_image','message'=>'The uploaded image is invalid.']],422);
        if (!is_dir($uploadDir) && !mkdir($uploadDir,0755,true) && !is_dir($uploadDir)) throw new RuntimeException('Unable to create gallery upload directory.');
        $name=bin2hex(random_bytes(18)).'.'.$allowed[$mime];
        if (!move_uploaded_file($tmp,$uploadDir.'/'.$name)) throw new RuntimeException('Unable to store uploaded media.');
        $filePath='uploads/gallery/'.$name;
    } elseif ($type==='video' && $method==='PATCH' && empty($input['external_url'])) {
        $existing=$pdo->prepare('SELECT file_path, source_type, external_url, thumbnail_path FROM miaradi_gallery_items WHERE id=:id');
        $existing->execute(['id'=>$id]); $old=$existing->fetch();
        if (!$old) api_json(['error'=>['code'=>'not_found','message'=>'Media item not found.']],404);
        $source=$old['source_type']; $filePath=$old['file_path']; $externalUrl=$old['external_url']; $thumbnail=$old['thumbnail_path'];
    } elseif ($type==='video') {
        $url=gallery_text($input,'external_url',1000,true);
        $external=gallery_external((string)$url); $source=$external['source_type']; $externalUrl=$external['external_url']; $thumbnail=$external['thumbnail_path'];
    } elseif ($method === 'PATCH') {
        $existing=$pdo->prepare('SELECT file_path, source_type, external_url, thumbnail_path FROM miaradi_gallery_items WHERE id=:id');
        $existing->execute(['id'=>$id]); $old=$existing->fetch();
        if (!$old) api_json(['error'=>['code'=>'not_found','message'=>'Media item not found.']],404);
        $source=$old['source_type']; $filePath=$old['file_path']; $externalUrl=$old['external_url']; $thumbnail=$old['thumbnail_path'];
    } else {
        api_json(['error'=>['code'=>'media_required','message'=>'Choose an image file or provide a video URL.']],422);
    }

    if ($method==='POST') {
        $stmt=$pdo->prepare('INSERT INTO miaradi_gallery_items (circuit_id,region,media_type,source_type,title_fr,title_en,description_fr,description_en,alt_text,file_path,external_url,thumbnail_path,is_published,is_hero,sort_order) VALUES (:circuit_id,:region,:media_type,:source_type,:title_fr,:title_en,:description_fr,:description_en,:alt_text,:file_path,:external_url,:thumbnail_path,:published,:is_hero,:sort_order)');
    } else {
        $stmt=$pdo->prepare('UPDATE miaradi_gallery_items SET circuit_id=:circuit_id,region=:region,media_type=:media_type,source_type=:source_type,title_fr=:title_fr,title_en=:title_en,description_fr=:description_fr,description_en=:description_en,alt_text=:alt_text,file_path=COALESCE(:file_path,file_path),external_url=:external_url,thumbnail_path=:thumbnail_path,is_published=:published,is_hero=:is_hero,sort_order=:sort_order WHERE id=:id');
    }
    $values=['circuit_id'=>$circuitId,'region'=>$region,'media_type'=>$type,'source_type'=>$source,'title_fr'=>$titleFr,'title_en'=>$titleEn,'description_fr'=>$descriptionFr,'description_en'=>$descriptionEn,'alt_text'=>$altText,'file_path'=>$filePath,'external_url'=>$externalUrl,'thumbnail_path'=>$thumbnail,'published'=>$published?1:0,'is_hero'=>$isHero?1:0,'sort_order'=>$sortOrder];
    if ($method==='PATCH') $values['id']=$id;
    $stmt->execute($values);
    $savedId=$method==='POST'?(int)$pdo->lastInsertId():(int)$id;
    api_json(['data'=>['id'=>$savedId,'media_type'=>$type,'source_type'=>$source,'is_published'=>$published,'is_hero'=>$isHero]]);
} catch (Throwable $e) {
    error_log('[miaradi-api] Gallery mutation failed: '.$e->getMessage());
    api_json(['error'=>['code'=>'gallery_save_failed','message'=>'The media item could not be saved. Check the server upload configuration.']],503);
}
