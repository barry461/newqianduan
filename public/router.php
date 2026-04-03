<?php
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($requestUri, PHP_URL_PATH) ?: '/';

if (is_file($_SERVER['DOCUMENT_ROOT'] . $path)) {
    return false;
}

if ($path === '/proxy-image') {
    $url = $_GET['url'] ?? '';
    if (!$url || !preg_match('#^https?://#i', $url)) {
        http_response_code(400);
        header('Content-Type: text/plain; charset=utf-8');
        echo 'invalid url';
        exit;
    }

    $imageConfig = require __DIR__ . '/../config/image.php';
    $allowedHosts = array_merge(
        [$imageConfig['host'] ?? 'pic.iiswca.cn'],
        $imageConfig['proxy_hosts'] ?? []
    );

    $host = parse_url($url, PHP_URL_HOST) ?: '';
    $allowed = false;
    foreach ($allowedHosts as $allowedHost) {
        if ($host === $allowedHost || str_ends_with($host, '.' . $allowedHost)) {
            $allowed = true;
            break;
        }
    }

    if (!$allowed) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=utf-8');
        echo 'forbidden host';
        exit;
    }

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    curl_setopt($ch, CURLOPT_ENCODING, '');
    curl_setopt($ch, CURLOPT_USERAGENT, $_SERVER['HTTP_USER_AGENT'] ?? 'Mozilla/5.0');
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Referer: https://www.91jav1.com/',
        'Origin: https://www.91jav1.com',
    ]);
    curl_setopt($ch, CURLOPT_HEADER, true);

    $response = curl_exec($ch);
    if ($response === false) {
        http_response_code(502);
        header('Content-Type: text/plain; charset=utf-8');
        echo 'proxy fetch failed';
        curl_close($ch);
        exit;
    }

    $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE) ?: 200;
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE) ?: 0;
    $rawHeaders = substr($response, 0, $headerSize);
    $body = substr($response, $headerSize);
    curl_close($ch);

    http_response_code($statusCode);
    foreach (explode("\r\n", $rawHeaders) as $headerLine) {
        if (!$headerLine || stripos($headerLine, 'HTTP/') === 0) {
            continue;
        }
        if (stripos($headerLine, 'Transfer-Encoding:') === 0) {
            continue;
        }
        if (stripos($headerLine, 'Content-Length:') === 0) {
            continue;
        }
        header($headerLine, false);
    }
    header('Cache-Control: public, max-age=600');
    header('Access-Control-Allow-Origin: *');
    echo $body;
    exit;
}

$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/index.php';
require __DIR__ . '/index.php';
