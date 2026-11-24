<?php
/**
 * Rotas com token longo (>150 chars) — dificulta cópia de URL fixa.
 * /r/{TOKEN}           → landing
 * /r/{TOKEN}/checkout  → checkout
 * /r/{TOKEN}/api/...   → API (mantém sessão do token)
 */
session_start();

$DATA = __DIR__ . '/data';
if (!is_dir($DATA)) mkdir($DATA, 0755, true);

function tok_file() {
    return $GLOBALS['DATA'] . '/tokens.json';
}
function read_json($f, $d = []) {
    if (!file_exists($f)) return $d;
    $j = json_decode(file_get_contents($f), true);
    return is_array($j) ? $j : $d;
}
function write_json($f, $data) {
    $tmp = $f . '.tmp';
    @file_put_contents($tmp, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    @rename($tmp, $f);
}

/** Gera token com mais de 150 caracteres */
function make_token() {
    // ~170+ chars
    $raw = random_bytes(64) . microtime(true) . random_bytes(32) . ($_SERVER['REMOTE_ADDR'] ?? '') . random_bytes(16);
    $t = rtrim(strtr(base64_encode(hash('sha512', $raw, true) . hash('sha256', $raw . mt_rand(), true) . random_bytes(24)), '+/', 'ab'), '=');
    // garante comprimento
    while (strlen($t) < 160) {
        $t .= rtrim(strtr(base64_encode(random_bytes(32)), '+/', 'xy'), '=');
    }
    return substr($t, 0, 180);
}

function save_token($token) {
    $list = read_json(tok_file(), []);
    $list[$token] = [
        'created' => time(),
        'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
        'last' => time(),
    ];
    // limpa tokens > 48h
    $now = time();
    foreach ($list as $k => $v) {
        if (($now - ($v['created'] ?? 0)) > 172800) unset($list[$k]);
    }
    // limita tamanho
    if (count($list) > 3000) {
        $list = array_slice($list, -2000, null, true);
    }
    write_json(tok_file(), $list);
}

function valid_token($token) {
    if (strlen($token) < 150) return false;
    if (!preg_match('/^[A-Za-z0-9]+$/', $token)) return false;
    $list = read_json(tok_file(), []);
    if (!isset($list[$token])) {
        // aceita token novo na primeira visita (criado no redirect)
        return false;
    }
    $list[$token]['last'] = time();
    write_json(tok_file(), $list);
    return true;
}

// Path: /r/TOKEN ou /r/TOKEN/checkout
$uri = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($uri, PHP_URL_PATH);
$path = rawurldecode($path);

// remove base se houver
$base = '';
if (file_exists(__DIR__ . '/config.php')) {
    @include __DIR__ . '/config.php';
    if (defined('BASE_PATH') && BASE_PATH !== '') {
        $base = rtrim(BASE_PATH, '/');
        if ($base && strpos($path, $base) === 0) {
            $path = substr($path, strlen($base)) ?: '/';
        }
    }
}
$base = (defined('BASE_PATH') && BASE_PATH !== '/' && BASE_PATH !== '.') ? rtrim(BASE_PATH, '/') : '';


if (!preg_match('#^/r/([A-Za-z0-9]{150,200})(/.*)?$#', $path, $m)) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Not found';
    exit;
}

$token = $m[1];
$rest = isset($m[2]) ? $m[2] : '';

// se token não existe ainda, registra (vindo do entry redirect)
$list = read_json(tok_file(), []);
if (!isset($list[$token])) {
    if (strlen($token) >= 150) {
        save_token($token);
    } else {
        http_response_code(404);
        exit('Invalid');
    }
} else {
    valid_token($token);
}

$_SESSION['url_token'] = $token;

// server_side_visit
{
    $vf = $DATA . '/visits.json';
    $list = read_json($vf, []);
    $list[] = [
        'id' => bin2hex(random_bytes(6)),
        'ts' => date('c'),
        'page' => (strpos($rest, 'checkout') !== false) ? 'checkout' : 'landing',
        'ip' => $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0',
        'ua' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 300),
        'ref' => substr($_SERVER['HTTP_REFERER'] ?? '', 0, 400),
    ];
    if (count($list) > 5000) $list = array_slice($list, -5000);
    write_json($vf, $list);
}

$prefix = ($base ? $base : '') . '/r/' . $token;

// sub-rotas de checkout (exclusivas por evento: /r/TOKEN/checkout/campinas ou /r/TOKEN/rio)
$isCheckout = false;
$evFromPath = '';

if (preg_match('#^/checkout(?:/([a-zA-Z0-9_-]+))?/?$#', $rest, $cm)) {
    $isCheckout = true;
    if (!empty($cm[1])) $evFromPath = strtolower($cm[1]);
} elseif (preg_match('#^/evento(?:/([a-zA-Z0-9_-]+))?/?$#', $rest, $cm)) {
    $isCheckout = true;
    if (!empty($cm[1])) $evFromPath = strtolower($cm[1]);
} elseif (preg_match('#^/([a-zA-Z0-9_-]+)/?$#', $rest, $cm)) {
    // Slugs diretos conhecidos de eventos
    $knownEvents = ['campinas', 'saopaulo', 'rio', 'santos', 'brasilia', 'piracicaba', 'ribeirao', 'blueline', 'estacoes'];
    if (in_array(strtolower($cm[1]), $knownEvents)) {
        $isCheckout = true;
        $evFromPath = strtolower($cm[1]);
    }
}

if ($isCheckout) {
    $file = __DIR__ . '/circuito-clean.html';
    if (!is_file($file)) { http_response_code(404); exit('checkout missing'); }
    $html = file_get_contents($file);

    // Se um evento específico foi passado na URL, injeta no script inicial
    if (!empty($evFromPath)) {
        $html = str_replace(
            "var evKey = (params.get('evento') || params.get('event') || '').toLowerCase().trim();",
            "var evKey = '" . addslashes($evFromPath) . "';",
            $html
        );
    }

    // reescreve links relativos de api e assets para funcionar sob /r/TOKEN/
    $html = str_replace(
        ["fetch('api.php", 'href="circuito-clean.html', "href='circuito-clean.html"],
        ["fetch('" . $prefix . "/api.php", 'href="' . $prefix . '/checkout', "href='" . $prefix . "/checkout"],
        $html
    );
    // api paths more carefully
    $html = preg_replace("#(['\"])api\\.php#", '$1' . $prefix . '/api.php', $html);
    header('Content-Type: text/html; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('X-Robots-Tag: noindex, nofollow');
    echo $html;
    exit;
}

if (preg_match('#^/api\\.php(.*)$#', $rest, $am) || strpos($rest, '/api.php') === 0) {
    // repassa para api.php
    $_SERVER['SCRIPT_NAME'] = ($base ? $base : '') . '/api.php';
    require __DIR__ . '/api.php';
    exit;
}

// default: landing (serve index.html atualizado)
$file = __DIR__ . '/index.html';
if (is_file($file)) {
    $html = file_get_contents($file);
    if (!empty($prefix)) {
        $html = str_replace(
            ['href="/circuito-clean.html"', "href='/circuito-clean.html'", "'/circuito-clean.html'", '"/circuito-clean.html"'],
            ['href="' . $prefix . '/checkout"', "href='" . $prefix . '/checkout\'', "'" . $prefix . "/checkout'", '"' . $prefix . '/checkout"'],
            $html
        );
        $html = str_replace("fetch('/api.php", "fetch('" . $prefix . "/api.php", $html);
    }
    header('Content-Type: text/html; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('X-Robots-Tag: noindex, nofollow');
    echo $html;
    exit;
}

http_response_code(404);
echo 'Landing page not found';
exit;
