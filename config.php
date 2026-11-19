<?php
/**
 * Auto-detecta BASE_PATH dinamicamente.
 * Funciona automaticamente na raiz do domínio ou em qualquer subpasta (ex: /app, /blue, etc.).
 */
if (!defined('BASE_PATH')) {
    $_scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $_baseClean = preg_replace('#/painel$#', '', $_scriptDir);
    define('BASE_PATH', ($_baseClean === '/' || $_baseClean === '.' || $_baseClean === '') ? '' : rtrim($_baseClean, '/'));
    unset($_scriptDir, $_baseClean);
}
