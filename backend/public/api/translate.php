<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/src/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

function translation_json(array $payload, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function libretranslate_config(): array
{
    $base = trim((string) app_env('LIBRETRANSLATE_URL', 'https://libretranslate.com'));
    $base = rtrim($base, '/');
    $apiKey = trim((string) app_env('LIBRETRANSLATE_API_KEY', ''));

    if (!preg_match('~^https://[a-z0-9.-]+(?::[0-9]{1,5})?$~i', $base)) {
        throw new RuntimeException('LIBRETRANSLATE_URL must be a trusted HTTPS origin.');
    }

    return [$base, $apiKey];
}

function libretranslate_request(string $url, array $payload = [], bool $post = false): array
{
    if (!function_exists('curl_init')) {
        throw new RuntimeException('PHP cURL extension is required for translation.');
    }

    $handle = curl_init($url);
    $headers = ['Accept: application/json'];
    if ($post) {
        $headers[] = 'Content-Type: application/json';
        curl_setopt($handle, CURLOPT_POST, true);
        curl_setopt($handle, CURLOPT_POSTFIELDS, json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    curl_setopt_array($handle, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_CONNECTTIMEOUT => 4,
        CURLOPT_TIMEOUT => 12,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
    ]);

    $body = curl_exec($handle);
    $status = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
    $error = curl_error($handle);
    curl_close($handle);

    if (!is_string($body) || $status < 200 || $status >= 300) {
        error_log('[miaradi-translate] Upstream request failed; HTTP ' . $status . ($error !== '' ? ': ' . $error : ''));
        throw new RuntimeException('Translation provider is unavailable.');
    }

    $decoded = json_decode($body, true);
    if (!is_array($decoded)) {
        throw new RuntimeException('Translation provider returned invalid data.');
    }
    return $decoded;
}

try {
    [$baseUrl, $apiKey] = libretranslate_config();

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        if (!isset($_SESSION['libretranslate_languages_cache'], $_SESSION['libretranslate_languages_cached_at'])
            || time() - (int) $_SESSION['libretranslate_languages_cached_at'] > 600) {
            $query = $apiKey !== '' ? '?api_key=' . rawurlencode($apiKey) : '';
            $languages = libretranslate_request($baseUrl . '/languages' . $query);
            if (!is_array($languages) || isset($languages['error'])) {
                throw new RuntimeException('Translation provider returned an invalid language list.');
            }
            $_SESSION['libretranslate_languages_cache'] = $languages;
            $_SESSION['libretranslate_languages_cached_at'] = time();
        }
        translation_json(['languages' => $_SESSION['libretranslate_languages_cache']]);
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: GET, POST');
        translation_json(['error' => 'Method not allowed.'], 405);
    }

    // A small per-session guard limits accidental request loops.
    $now = time();
    $rate = $_SESSION['translation_rate'] ?? ['start' => $now, 'count' => 0];
    if ($now - (int) $rate['start'] >= 60) {
        $rate = ['start' => $now, 'count' => 0];
    }
    $rate['count'] = (int) $rate['count'] + 1;
    $_SESSION['translation_rate'] = $rate;
    if ($rate['count'] > 90) {
        translation_json(['error' => 'Translation limit reached. Please wait a moment.'], 429);
    }

    $input = json_decode((string) file_get_contents('php://input'), true);
    if (!is_array($input)) {
        translation_json(['error' => 'Invalid JSON body.'], 400);
    }

    $target = strtolower(trim((string) ($input['target'] ?? '')));
    $source = strtolower(trim((string) ($input['source'] ?? 'auto')));
    $texts = $input['texts'] ?? null;

    if (!preg_match('/^[a-z]{2,3}(?:-[a-z0-9]{2,8})?$/', $target)
        || !in_array($source, ['auto', $target], true) && !preg_match('/^[a-z]{2,3}(?:-[a-z0-9]{2,8})?$/', $source)) {
        translation_json(['error' => 'Unsupported language code.'], 400);
    }
    if (!is_array($texts) || count($texts) < 1 || count($texts) > 25) {
        translation_json(['error' => 'Send between 1 and 25 text segments per request.'], 400);
    }

    $languages = $_SESSION['libretranslate_languages_cache'] ?? null;
    if (!is_array($languages)) {
        $query = $apiKey !== '' ? '?api_key=' . rawurlencode($apiKey) : '';
        $languages = libretranslate_request($baseUrl . '/languages' . $query);
        $_SESSION['libretranslate_languages_cache'] = $languages;
        $_SESSION['libretranslate_languages_cached_at'] = $now;
    }
    $supported = [];
    foreach ($languages as $language) {
        if (is_array($language) && isset($language['code'])) {
            $supported[] = strtolower((string) $language['code']);
        }
    }
    if (!in_array($target, $supported, true) || ($source !== 'auto' && !in_array($source, $supported, true))) {
        translation_json(['error' => 'The selected language is not supported by this translation server.'], 400);
    }

    $results = [];
    $totalLength = 0;
    foreach ($texts as $text) {
        if (!is_string($text)) {
            translation_json(['error' => 'Each text segment must be a string.'], 400);
        }
        $textLength = function_exists('mb_strlen') ? mb_strlen($text, 'UTF-8') : strlen($text);
        $totalLength += $textLength;
        if ($textLength > 2000 || $totalLength > 12000) {
            translation_json(['error' => 'Text is too long for one translation request.'], 413);
        }
        if (trim($text) === '' || $target === $source) {
            $results[] = $text;
            continue;
        }

        $payload = ['q' => $text, 'source' => $source, 'target' => $target, 'format' => 'text'];
        if ($apiKey !== '') {
            $payload['api_key'] = $apiKey;
        }
        $translated = libretranslate_request($baseUrl . '/translate', $payload, true);
        if (!isset($translated['translatedText']) || !is_string($translated['translatedText'])) {
            throw new RuntimeException('Translation provider returned an invalid translation.');
        }
        $results[] = $translated['translatedText'];
    }

    translation_json(['translations' => $results]);
} catch (Throwable $exception) {
    error_log('[miaradi-translate] ' . $exception->getMessage());
    translation_json(['error' => 'Automatic translation is temporarily unavailable.'], 502);
}
