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

// sub-rotas
if ($rest === '/checkout' || $rest === '/checkout/') {
    $file = __DIR__ . '/circuito-clean.html';
    if (!is_file($file)) { http_response_code(404); exit('checkout missing'); }
    $html = file_get_contents($file);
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

// default: landing (index shell)
$file = __DIR__ . '/index.php';
// serve landing HTML com iframe apontando paths com token
ob_start();
// Simula index sem redirect loop — extrai só o HTML do index
// Melhor: incluir lógica inline
$BASE = $base;
$TOKEN_PREFIX = $prefix;
include_landing($BASE, $TOKEN_PREFIX);
exit;

function include_landing($BASE, $TOKEN_PREFIX) {
    $checkout = htmlspecialchars($TOKEN_PREFIX . '/checkout');
    $campinas = ($BASE ? $BASE : '') . '/campinas/unica';
    $apiRoot = ($BASE ? $BASE : '') . '/api.php';
    $apiVisit = htmlspecialchars($apiRoot . '?action=visit&page=landing&ref=' . rawurlencode($_SERVER['HTTP_REFERER'] ?? ''));
    $wa = 'https://wa.me/5511912010027';
    header('Content-Type: text/html; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('X-Robots-Tag: noindex, nofollow');
    echo '<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
<meta name="theme-color" content="#0072ce">
<meta name="robots" content="noindex,nofollow">
<title>Porto Saúde - Blue Run Campinas</title>
<meta name="description" content="Porto Saúde Blue Run 2026 - Campinas. 5K e 10K. 22 de novembro de 2026. Inscreva-se.">
<link rel="icon" href="https://minio.hotsites.nortemkt.com/hotsites/assets/nfIeKz46hIKHbNYRLW29NWBoARKP7glGsTUTRrjY.svg" type="image/svg+xml">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%;width:100%;overflow:hidden;font-family:Montserrat,system-ui,sans-serif;background:#ffffff}
.frame-wrap{position:fixed;inset:0;width:100%;background:#ffffff}
iframe{width:100%;height:100%;border:0;display:block;background:#ffffff}
.loader{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;background:#0d1b2a;color:#fff;z-index:2;transition:opacity .4s}
.loader.hide{opacity:0;pointer-events:none}
.spinner{width:40px;height:40px;border:3px solid rgba(0,114,206,.25);border-top-color:#0072ce;border-radius:50%;animation:spin .8s linear infinite;margin-bottom:16px}
@keyframes spin{to{transform:rotate(360deg)}}
.cta-bar{position:fixed;bottom:0;left:0;right:0;height:72px;background:linear-gradient(90deg,#0a2540,#004b87);display:flex;align-items:center;justify-content:center;gap:16px;padding:0 16px;z-index:99999;box-shadow:0 -8px 32px rgba(0,0,0,.45)}
.cta-meta{color:rgba(255,255,255,.85);font-size:12px;font-weight:600;line-height:1.3;text-align:right}
.cta-meta strong{display:block;color:#fff;font-size:13px}
.btn-inscreva{display:inline-flex;align-items:center;gap:10px;background:#0072ce;color:#fff;font-weight:800;font-size:15px;letter-spacing:.04em;padding:16px 32px;border-radius:999px;text-decoration:none;box-shadow:0 4px 18px rgba(0,114,206,.45);animation:pulse-btn 2s infinite}
.btn-inscreva .dot{width:10px;height:10px;border-radius:50%;background:#fff;animation:pulse-dot 1.5s infinite}
@keyframes pulse-dot{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.5;transform:scale(1.3)}}
@keyframes pulse-btn{0%,100%{box-shadow:0 4px 18px rgba(0,114,206,.45)}50%{box-shadow:0 4px 24px rgba(0,114,206,.7),0 0 0 6px rgba(0,114,206,.15)}}
@media(max-width:480px){.cta-meta{display:none}.btn-inscreva{width:100%;justify-content:center}.cta-bar{height:68px;padding:0 12px}}
</style>
</head>
<body>
<div class="frame-wrap">
  <div class="loader" id="loader"><div class="spinner"></div><p>Carregando Blue Run Campinas&hellip;</p></div>
  <iframe id="frame" src="'.htmlspecialchars($campinas).'" title="Porto Sa&uacute;de - Blue Run Campinas" allow="fullscreen; autoplay" loading="eager"></iframe>
</div>
<div class="cta-bar">
  <div class="cta-meta"><strong>22.NOV.2026 · Campinas</strong>5K · 10K</div>
  <a class="btn-inscreva" href="'.$checkout.'"><span class="dot"></span> INSCREVA-SE</a>
</div>
<script>
(function(){
  var frame=document.getElementById("frame"), loader=document.getElementById("loader");
  frame.addEventListener("load", function(){ loader.classList.add("hide"); setTimeout(function(){ loader.style.display="none"; }, 400); });
  setTimeout(function(){ loader.classList.add("hide"); }, 15000);
  try { fetch("'.$apiVisit.'", {method:"POST", keepalive:true}); } catch(e){}
})();
</script>
</body>
</html>';
}
