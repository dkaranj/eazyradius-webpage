<?php
declare(strict_types=1);

$configFile = __DIR__ . '/../config.php';
$config = require (is_file($configFile) ? $configFile : __DIR__ . '/../config.sample.php');

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function cfg(string $key, string $fallback = ''): string {
    global $config;
    return (string)($config[$key] ?? $fallback);
}
function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $dsn = 'mysql:host=' . cfg('db_host') . ';dbname=' . cfg('db_name') . ';charset=utf8mb4';
    return $pdo = new PDO($dsn, cfg('db_user'), cfg('db_pass'), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
/** Read a submitted text field, trimmed and cut to a maximum number of characters. */
function field(array $source, string $key, int $max): string {
    $value = $source[$key] ?? '';
    if (!is_string($value)) return '';
    $value = trim($value);
    return preg_match('/^.{0,' . $max . '}/su', $value, $m) ? $m[0] : '';
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_valid(): bool {
    return isset($_POST['csrf'], $_SESSION['csrf']) && is_string($_POST['csrf'])
        && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}
/** Services, coloured in fibre-core order: blue, orange, green, brown, slate, white, red, black, yellow. */
function service_catalog(): array {
    return [
        ['core'=>'#0a66e8','title'=>'Home Fibre Internet','desc'=>'Fast connections for streaming, learning, working and everyday browsing.'],
        ['core'=>'#f5820d','title'=>'Wireless Internet','desc'=>'Broadband over wireless links for areas that fibre does not reach.'],
        ['core'=>'#1c9e4b','title'=>'Business & Enterprise Internet','desc'=>'Connectivity for offices, shops and growing teams.'],
        ['core'=>'#8a5a2b','title'=>'Fibre Deployment (FTTH & FTTB)','desc'=>'Fibre rollout, last-mile installation, structured cabling and customer connections.'],
        ['core'=>'#7b8794','title'=>'Fibre Splicing & Testing','desc'=>'Jointing, termination, fault tracing and testing.'],
        ['core'=>'#ffffff','title'=>'Network Design & Maintenance','desc'=>'Planning, configuration, troubleshooting and ongoing technical support.'],
        ['core'=>'#d7263d','title'=>'Wi-Fi & Hotspot Solutions','desc'=>'Managed Wi-Fi and hotspot setups for public and private spaces.'],
        ['core'=>'#111111','title'=>'Cloud, Hosting & Servers','desc'=>'Hosting and server setup, deployment and maintenance.'],
        ['core'=>'#f4c20d','title'=>'ICT Consultancy & Support','desc'=>'Technical advice, system setup and IT support for organisations.'],
    ];
}
function packages(): array {
    return [
        ['name'=>'Home Connect','for'=>'Everyday browsing, learning and streaming at home.'],
        ['name'=>'Family Plus','for'=>'Busy households with many devices online at once.'],
        ['name'=>'Business Pro','for'=>'Shops and offices that depend on being online.'],
        ['name'=>'Enterprise','for'=>'Larger organisations that need a connection planned around them.'],
    ];
}
function enquiry_topics(): array {
    return [
        'Services' => array_column(service_catalog(), 'title'),
        'Internet plans' => array_column(packages(), 'name'),
        'Other' => ['Coverage check', 'Partnership', 'Something else'],
    ];
}
