<?php
/**
 * Entrada: gera URL com 160–180 caracteres e redireciona.
 * A cada acesso a URL é diferente.
 */
session_start();

$DATA = __DIR__ . '/data';
if (!is_dir($DATA)) mkdir($DATA, 0755, true);

function make_token() {
    $raw = random_bytes(64) . microtime(true) . random_bytes(48);
    $t = rtrim(strtr(base64_encode(hash('sha512', $raw, true) . hash('sha384', $raw . random_bytes(16), true) . random_bytes(20)), '+/', 'Kx'), '=');
    while (strlen($t) < 160) {
        $t .= rtrim(strtr(base64_encode(random_bytes(40)), '+/', 'Zm'), '=');
    }
    return substr($t, 0, 176);
}

$base = '';
if (file_exists(__DIR__ . '/config.php')) {
    @include __DIR__ . '/config.php';
    if (defined('BASE_PATH')) $base = rtrim(BASE_PATH, '/');
}
$base = ($base !== '/' && $base !== '.') ? $base : '';


$token = make_token();
$file = $DATA . '/tokens.json';
$list = [];
if (file_exists($file)) {
    $list = json_decode(file_get_contents($file), true) ?: [];
}
$list[$token] = ['created' => time(), 'ip' => $_SERVER['REMOTE_ADDR'] ?? '', 'last' => time()];
// purge old
$now = time();
foreach ($list as $k => $v) {
    if (($now - ($v['created'] ?? 0)) > 172800) unset($list[$k]);
}
@file_put_contents($file, json_encode($list));

$qs = !empty($_SERVER['QUERY_STRING']) ? ('?' . $_SERVER['QUERY_STRING']) : '';
$target = ($base ? $base : '') . '/r/' . $token . $qs;
header('Cache-Control: no-store, no-cache, must-revalidate');
header('X-Robots-Tag: noindex, nofollow');
header('Location: ' . $target, true, 302);
exit;
