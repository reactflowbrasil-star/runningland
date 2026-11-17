<?php
@include __DIR__ . '/config.php';
if (!defined('BASE_PATH')) define('BASE_PATH', '');
/**
 * Proxy SPA Circuito das Estações
 * - Remove X-Frame-Options
 * - Reescreve assets
 * - Corrige hostname na API (evita 404 em domínio próprio)
 */
error_reporting(0);
ini_set('display_errors', '0');

$ORIGIN = 'https://www.circuitobluerun.com.br';
$FORCE_HOST = 'www.circuitobluerun.com.br';

$path = isset($_GET['path']) ? $_GET['path'] : '/campinas/unica';
$path = '/' . ltrim($path, '/');
if (preg_match('#^[a-z]+://#i', $path) || strpos($path, '..') !== false) {
    http_response_code(400);
    exit('Invalid path');
}

$qs = $_SERVER['QUERY_STRING'] ?? '';
parse_str($qs, $params);
unset($params['path']);
$extra = http_build_query($params);
$url = $ORIGIN . $path . ($extra !== '' ? ('?' . $extra) : '');

$ua = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36';
$ctype = 'text/html; charset=UTF-8';
$code = 200;

function proxy_fetch($url, $ua, &$ctype, &$code) {
    if (!function_exists('curl_init')) {
        $ctx = stream_context_create([
            'http' => ['header' => "User-Agent: $ua\r\n", 'timeout' => 45, 'follow_location' => 1],
            'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
        ]);
        $body = @file_get_contents($url, false, $ctx);
        $headers = function_exists('http_get_last_response_headers') ? http_get_last_response_headers() : [];
        if (!empty($headers)) {
            foreach ($headers as $h) {
                if (stripos($h, 'Content-Type:') === 0) $ctype = trim(substr($h, 13));
                if (preg_match('#HTTP/\d(?:\.\d)?\s+(\d+)#', $h, $m)) $code = (int)$m[1];
            }
        }
        return $body;
    }
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 5,
        CURLOPT_TIMEOUT => 45,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_USERAGENT => $ua,
        CURLOPT_HEADER => true,
        CURLOPT_HTTPHEADER => [
            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            'Accept-Language: pt-BR,pt;q=0.9',
        ],
    ]);
    $raw = curl_exec($ch);
    if ($raw === false) return false;
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $hs = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $headersRaw = substr($raw, 0, $hs);
    $body = substr($raw, $hs);
    if (preg_match('/Content-Type:\s*([^\r\n]+)/i', $headersRaw, $m)) {
        $ctype = trim($m[1]);
    }
    curl_close($ch);
    return $body;
}

$body = proxy_fetch($url, $ua, $ctype, $code);
if ($body === false || $body === null) {
    http_response_code(502);
    header('Content-Type: text/html; charset=utf-8');
    echo '<h1>Erro no proxy</h1><p>URL: '.htmlspecialchars($url).'</p><p>Habilite cURL no PHP.</p>';
    exit;
}

$isHtml = stripos($ctype, 'text/html') !== false;
$isJs = stripos($ctype, 'javascript') !== false || stripos($ctype, 'ecmascript') !== false || preg_match('/\.js(\?|$)/i', $path);
$isCss = stripos($ctype, 'text/css') !== false || preg_match('/\.css(\?|$)/i', $path);

function rewrite_paths($text) {
    $text = str_replace('https://www.circuitobluerun.com.br/', '/', $text);
    $text = str_replace('http://www.circuitobluerun.com.br/', '/', $text);
    $text = str_replace('https://www.circuitodasestacoes.com.br/', '/', $text);
    $text = str_replace('http://www.circuitodasestacoes.com.br/', '/', $text);
    // Running Land / Inscrição → checkout
    $text = preg_replace(
        '#https://www\.runningland\.com\.br/(blue-run-2026-campinas|circuito-das-estacoes-2026-ver-o-goiania)[^"\'\s]*#i',
        '/circuito-clean.html',
        $text
    );
    return $text;
}

if ($isHtml) {
    $body = rewrite_paths($body);
    $bp = (BASE_PATH === '' ? '' : rtrim(BASE_PATH, '/'));
    $baseHref = ($bp === '' ? '/' : $bp . '/');

    // Paths com / no início IGNORAM <base href> — precisa prefixar a subpasta
    if ($bp !== '') {
        $body = preg_replace('#([\"\\\'])/(assets|goiania|hotsites)/#', '$1' . $bp . '/$2/', $body);
    }

    if (preg_match('/<head[^>]*>/i', $body)) {
        $hideCta = '<style id="hide-lp-cta">/* esconde botões INSCREVA-SE, WhatsApp e botões Google Play / App Store */'
            . '[class*="inscreva" i],[class*="subscribe" i],[class*="cta-fixed" i],'
            . '[class*="whatsapp" i],[class*="whats-app" i],[id*="whatsapp" i],a[href*="wa.me"],a[href*="whatsapp.com"],'
            . 'a[href*="play.google.com"],a[href*="apple.com"],a[href*="apps.apple.com"],'
            . '.button-group:has(.store),.button-group:has(a[href*="play.google"]),.button-group:has(a[href*="apple"]),'
            . 'a.button:has(.store),'
            . 'a[href*="runningland.com.br"],button[class*="fixed" i],'
            . 'div[style*="position: fixed"][style*="bottom"],'
            . 'div[style*="position:fixed"][style*="bottom"]'
            . '{display:none!important;visibility:hidden!important;pointer-events:none!important;}'
            . 'body{padding-bottom:80px!important;}</style>';
        $body = preg_replace('/(<head[^>]*>)/i', '$1<base href="' . $baseHref . '">' . $hideCta, $body, 1);
    }
} elseif ($isJs) {
    $body = rewrite_paths($body);

    // PATCH CRÍTICO: força hostname do evento oficial (evita 404 no domínio do cliente)
    // Original: function g7(){const e=window.location.hostname,l=Sm.includes(e)||e.endsWith(".trycloudflare.com");return{hostname:e,isMainHostname:l}}
    $body = preg_replace(
        '/function g7\(\)\{const e=window\.location\.hostname,l=Sm\.includes\(e\)\|\|e\.endsWith\("\.trycloudflare\.com"\);return\{hostname:e,isMainHostname:l\}\}/',
        'function g7(){return{hostname:"' . $FORCE_HOST . '",isMainHostname:false}}',
        $body
    );

    // fallback se minificação variar levemente
    if (strpos($body, 'hostname:"' . $FORCE_HOST . '"') === false) {
        $body = str_replace(
            'const e=window.location.hostname,l=Sm.includes(e)||e.endsWith(".trycloudflare.com");return{hostname:e,isMainHostname:l}',
            'return{hostname:"' . $FORCE_HOST . '",isMainHostname:false};const e=window.location.hostname,l=true',
            $body
        );
    }

    // Basename da subpasta — React Router precisa disso para /running/goiania/verao
    $bp = (BASE_PATH === '' ? '' : rtrim(BASE_PATH, '/'));
    if ($bp !== '') {
        $body = str_replace(
            'const{isMainHostname:e}=g7(),l=Mg(se1(e));',
            'const{isMainHostname:e}=g7(),l=Mg(se1(e),{basename:"' . $bp . '"});',
            $body
        );
    }
} elseif ($isCss) {
    $body = rewrite_paths($body);
}

http_response_code($code > 0 ? $code : 200);
header('Content-Type: ' . $ctype);
header('Content-Security-Policy: frame-ancestors *');
header('Access-Control-Allow-Origin: *');
header('Cache-Control: public, max-age=60');
echo $body;
