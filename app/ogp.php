<?php
// Google Mapsのページから、カード用のOGP情報を取得する。
header('Content-Type: application/json; charset=utf-8');
$allowed_hosts = ['maps.app.goo.gl', 'maps.google.com', 'www.google.com', 'www.google.co.jp'];
$url = $_GET['url'] ?? '';

for ($i = 0; $i < 5; $i++) {
    $parts = parse_url($url);
    if (!$parts || ($parts['scheme'] ?? '') !== 'https' || !in_array(strtolower($parts['host'] ?? ''), $allowed_hosts, true)
        || isset($parts['user']) || isset($parts['pass']) || (isset($parts['port']) && $parts['port'] !== 443)) {
        break;
    }

    $headers = [];
    $body = '';
    $curl = curl_init($url);
    curl_setopt_array($curl, [
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_TIMEOUT => 6,
        CURLOPT_USERAGENT => 'facebookexternalhit/1.1',
        CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
        CURLOPT_HEADERFUNCTION => function ($curl, $line) use (&$headers) {
            $headers[] = $line;
            return strlen($line);
        },
        CURLOPT_WRITEFUNCTION => function ($curl, $chunk) use (&$body) {
            if (strlen($body) + strlen($chunk) > 2 * 1024 * 1024) return 0;
            $body .= $chunk;
            return strlen($chunk);
        },
    ]);
    $ok = curl_exec($curl);
    $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);
    if ($ok === false) break;

    if ($status >= 300 && $status < 400) {
        $location = '';
        foreach ($headers as $line) {
            if (stripos($line, 'Location:') === 0) $location = trim(substr($line, 9));
        }
        // 相対パスの転送先は現在の許可済みホストに限定する。
        if (str_starts_with($location, '/') && !str_starts_with($location, '//')) {
            $location = 'https://' . $parts['host'] . $location;
        }
        $url = $location;
        continue;
    }
    if ($status !== 200) break;

    $document = new DOMDocument();
    libxml_use_internal_errors(true);
    // DOMDocumentにUTF-8を明示し、日本語のOGPが文字化けしないようにする。
    $document->loadHTML('<?xml encoding="UTF-8">' . $body);
    libxml_clear_errors();
    $ogp = ['title' => '', 'description' => '', 'image' => ''];
    foreach ($document->getElementsByTagName('meta') as $meta) {
        $key = substr($meta->getAttribute('property'), 3);
        if (str_starts_with($meta->getAttribute('property'), 'og:') && array_key_exists($key, $ogp)) {
            $ogp[$key] = $meta->getAttribute('content');
        }
    }
    echo json_encode($ogp, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit();
}

http_response_code(400);
echo json_encode(['error' => 'OGP情報を取得できませんでした。'], JSON_UNESCAPED_UNICODE);
