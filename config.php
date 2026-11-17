<?php
/**
 * Auto-detecta BASE_PATH dinamicamente.
 * Funciona automaticamente na raiz do domínio ou em qualquer subpasta (ex: /app, /blue, etc.).
 */
if (!defined('BASE_PATH')) {
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    // Se o script estiver em /painel, remove o /painel para pegar a raiz da aplicação
    $base = preg_replace('#/painel$#', '', $scriptDir);
    define('BASE_PATH', ($base === '/' || $base === '.') ? '' : rtrim($base, '/'));
}
