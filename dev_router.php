<?php
// Servidor embutido do PHP (built-in server router)
$uri = $_SERVER['REQUEST_URI'];
$path = parse_url($uri, PHP_URL_PATH);
$file = __DIR__ . $path;

// Se for arquivo estático existente (imagens, css, js, etc.)
if ($path !== '/' && file_exists($file) && !is_dir($file)) {
    return false;
}

// Painel
if (preg_match('#^/painel(/.*)?$#', $path, $m)) {
    $sub = isset($m[1]) ? $m[1] : '';
    if ($sub === '' || $sub === '/') {
        require __DIR__ . '/painel/index.php';
        return true;
    }
    $target = __DIR__ . '/painel' . $sub;
    if (file_exists($target) && !is_dir($target)) {
        return false;
    }
    require __DIR__ . '/painel/index.php';
    return true;
}

// URLs randomizadas /r/{token}...
if (preg_match('#^/r/([A-Za-z0-9]{150,200})(.*)$#', $path)) {
    require __DIR__ . '/router.php';
    return true;
}

// Proxy SPA
if (preg_match('#^/(assets|campinas|goiania|hotsites)/(.*)$#', $path, $m)) {
    $_GET['path'] = '/' . $m[1] . '/' . $m[2];
    require __DIR__ . '/proxy.php';
    return true;
}

// Raiz
if ($path === '/' || $path === '/index.php') {
    require __DIR__ . '/index.php';
    return true;
}

// Fallback: se arquivo existir
if (file_exists($file) && !is_dir($file)) {
    return false;
}

// Padrão
require __DIR__ . '/index.php';
