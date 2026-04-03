<?php

namespace app\controller;

use app\BaseController;

class Proxy extends BaseController
{
    public function image()
    {
        $url = $this->request->get('url', '');
        if (!$url || !preg_match('#^https?://#i', $url)) {
            return response('invalid url', 400)->contentType('text/plain');
        }

        $imageConfig = config('image');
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
            return response('forbidden host', 403)->contentType('text/plain');
        }

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($ch, CURLOPT_ENCODING, '');
        curl_setopt($ch, CURLOPT_USERAGENT, $this->request->header('user-agent', 'Mozilla/5.0'));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Referer: https://www.91jav1.com/',
            'Origin: https://www.91jav1.com',
        ]);
        curl_setopt($ch, CURLOPT_HEADER, true);

        $response = curl_exec($ch);
        if ($response === false) {
            curl_close($ch);
            return response('proxy fetch failed', 502)->contentType('text/plain');
        }

        $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE) ?: 200;
        $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE) ?: 0;
        $rawHeaders = substr($response, 0, $headerSize);
        $body = substr($response, $headerSize);
        curl_close($ch);

        $resp = response($body, $statusCode);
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
            $parts = explode(':', $headerLine, 2);
            if (count($parts) === 2) {
                $resp->header($parts[0], trim($parts[1]));
            }
        }
        $resp->header('Cache-Control', 'public, max-age=600');
        $resp->header('Access-Control-Allow-Origin', '*');
        return $resp;
    }
}
