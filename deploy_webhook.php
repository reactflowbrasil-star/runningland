<?php
/**
 * Webhook de Deploy Automático — GitHub Push
 * circuitoblue.run.place
 */
error_reporting(E_ALL);
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');

define('DEPLOY_SECRET', 'runningland_deploy_sec_99a8b7c6');
define('GITHUB_REPO', 'reactflowbrasil-star/runningland');
define('GITHUB_TOKEN', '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');
define('TARGET_DIR', __DIR__);

function log_deploy($msg) {
    $log_file = TARGET_DIR . '/data/deploy.log';
    $dir = dirname($log_file);
    if (!is_dir($dir)) @mkdir($dir, 0755, true);
    $time = date('Y-m-d H:i:s');
    @file_put_contents($log_file, "[$time] $msg\n", FILE_APPEND);
}

// 1. Validação de Acesso
$req_secret = $_GET['token'] ?? $_POST['token'] ?? '';
$hub_sig = $_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? '';
$payload_raw = file_get_contents('php://input');

$authorized = false;

// Se passou token via query/post
if ($req_secret && hash_equals(DEPLOY_SECRET, $req_secret)) {
    $authorized = true;
}

// Se veio do GitHub com HMAC SHA-256
if (!$authorized && $hub_sig && DEPLOY_SECRET) {
    $known_sig = 'sha256=' . hash_hmac('sha256', $payload_raw, DEPLOY_SECRET);
    if (hash_equals($known_sig, $hub_sig)) {
        $authorized = true;
    }
}

if (!$authorized) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Acesso negado: token ou assinatura inválida']);
    exit;
}

// 2. Verifica se é evento de push
$event = $_SERVER['HTTP_X_GITHUB_EVENT'] ?? 'push';
if ($event === 'ping') {
    log_deploy("Ping recebido do GitHub com sucesso.");
    echo json_encode(['ok' => true, 'message' => 'Pong! Webhook configurado e ativo.']);
    exit;
}

if ($event !== 'push' && empty($_GET['force'])) {
    echo json_encode(['ok' => true, 'message' => "Evento ignorado: $event"]);
    exit;
}

log_deploy("Iniciando deploy automático disparado por $event...");

// 3. Download do ZIP do repositório via API do GitHub
$zip_url = "https://api.github.com/repos/" . GITHUB_REPO . "/zipball/main";
$tmp_zip = sys_get_temp_dir() . '/runningland_deploy_' . time() . '.zip';
$tmp_extract = sys_get_temp_dir() . '/runningland_extract_' . time();

$ch = curl_init($zip_url);
$fp = fopen($tmp_zip, 'wb');
curl_setopt_array($ch, [
    CURLOPT_FILE => $fp,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_TIMEOUT => 90,
    CURLOPT_HTTPHEADER => [
        'User-Agent: DirectAdmin-AutoDeploy/1.0',
        'Authorization: Bearer ' . GITHUB_TOKEN,
        'Accept: application/vnd.github.v3+json'
    ]
]);
$ok = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
fclose($fp);

if (!$ok || $http_code < 200 || $http_code >= 300 || !filesize($tmp_zip)) {
    log_deploy("ERRO: Falha ao baixar ZIP do GitHub. HTTP: $http_code");
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => "Falha no download do repositório (HTTP $http_code)"]);
    @unlink($tmp_zip);
    exit;
}

// 4. Extração do ZIP
if (!class_exists('ZipArchive')) {
    log_deploy("ERRO: Extensão ZipArchive não encontrada no PHP.");
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'ZipArchive não disponível']);
    @unlink($tmp_zip);
    exit;
}

$zip = new ZipArchive();
if ($zip->open($tmp_zip) !== true) {
    log_deploy("ERRO: Falha ao abrir arquivo ZIP.");
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Falha ao descompactar']);
    @unlink($tmp_zip);
    exit;
}

mkdir($tmp_extract, 0755, true);
$zip->extractTo($tmp_extract);
$zip->close();
@unlink($tmp_zip);

// GitHub cria uma pasta interna raiz tipo "reactflowbrasil-star-runningland-72f6661"
$subdirs = glob($tmp_extract . '/*', GLOB_ONLYDIR);
$source_dir = !empty($subdirs) ? $subdirs[0] : $tmp_extract;

// 5. Cópia recursiva preservando data/ e deploy_webhook.php
function sync_dir($src, $dst) {
    $dir = opendir($src);
    if (!is_dir($dst)) @mkdir($dst, 0755, true);
    while (($file = readdir($dir)) !== false) {
        if ($file === '.' || $file === '..') continue;
        $s = $src . '/' . $file;
        $d = $dst . '/' . $file;
        if (is_dir($s)) {
            // Preserva pasta data/ existente (apenas cria arquivos se não existirem)
            if ($file === 'data' && is_dir($d)) {
                sync_data_dir($s, $d);
                continue;
            }
            sync_dir($s, $d);
        } else {
            // Não sobrescrever deploy_webhook.php se for a versão do servidor
            if ($file === 'deploy_webhook.php' && file_exists($d)) {
                continue;
            }
            @copy($s, $d);
            @chmod($d, 0644);
        }
    }
    closedir($dir);
    @chmod($dst, 0755);
}

function sync_data_dir($src, $dst) {
    $dir = opendir($src);
    while (($file = readdir($dir)) !== false) {
        if ($file === '.' || $file === '..') continue;
        $s = $src . '/' . $file;
        $d = $dst . '/' . $file;
        if (!file_exists($d)) {
            if (is_dir($s)) sync_dir($s, $d);
            else {
                @copy($s, $d);
                @chmod($d, 0644);
            }
        }
    }
    closedir($dir);
}

sync_dir($source_dir, TARGET_DIR);

// Limpeza temporária
function del_tree($dir) {
    $files = array_diff(scandir($dir), ['.', '..']);
    foreach ($files as $file) {
        (is_dir("$dir/$file")) ? del_tree("$dir/$file") : @unlink("$dir/$file");
    }
    return @rmdir($dir);
}
del_tree($tmp_extract);

log_deploy("Deploy concluído com sucesso!");

echo json_encode([
    'ok' => true,
    'message' => 'Deploy executado e arquivos sincronizados com sucesso!',
    'repo' => GITHUB_REPO,
    'timestamp' => date('c')
]);
