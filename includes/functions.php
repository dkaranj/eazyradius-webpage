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
/** Fibre colour code, used in order within each service group (maximum 12 per group). */
function core_colour(int $i): string {
    $colours = ['#0a66e8','#f5820d','#1c9e4b','#8a5a2b','#7b8794','#ffffff',
                '#d7263d','#111111','#f4c20d','#7a3fc4','#e8638f','#0fb5c4'];
    return $colours[$i % count($colours)];
}
/** A photo in assets/photos/ replaces the illustration with the same name. */
function service_image(string $name): string {
    foreach (['jpg', 'jpeg', 'png', 'webp'] as $type) {
        if (is_file(__DIR__ . "/../assets/photos/$name.$type")) return "assets/photos/$name.$type";
    }
    return "assets/img/$name.svg";
}
function service_groups(): array {
    return [
        ['name'=>'Internet', 'image'=>'internet', 'alt'=>'Illustration of a house with a router sending Wi-Fi', 'intro'=>'Connections for homes, businesses and shared spaces.', 'items'=>[
            'Home Fibre Internet' => 'Fast connections for streaming, learning, working and everyday browsing.',
            'Wireless Internet' => 'Broadband over wireless links for areas that fibre does not reach.',
            'Business & Enterprise Internet' => 'Connectivity for offices, shops and growing teams.',
            'Managed Wi-Fi' => 'Wi-Fi setup and management for homes, offices and public spaces.',
        ]],
        ['name'=>'Fibre & cabling', 'image'=>'fibre', 'alt'=>'Illustration of a pole-mounted cable, joint closure and coloured fibre cores', 'intro'=>'We deploy, install, splice, test and repair network cabling.', 'items'=>[
            'Fibre Deployment (FTTH & FTTB)' => 'Fibre rollout to homes and buildings, including last-mile connections.',
            'Aerial & Underground Fibre' => 'Pole line, duct and trenched cable installation.',
            'Cable Rigging' => 'Rigging, pulling, tensioning and securing of network cables.',
            'Fibre Splicing & Termination' => 'Fusion splicing, joint closures, ODFs and connector termination.',
            'Fibre Testing & Fault Repair' => 'OTDR and power meter testing, fault tracing and restoration of breaks.',
            'CAT6 Installation' => 'Structured cabling, data points, termination, labelling and testing.',
            'Racks, Cabinets & Patch Panels' => 'Mounting, patching and tidy cable management.',
            'Router, Switch & ONT Installation' => 'Fitting and configuring network equipment at your premises.',
            'Network Survey & Design' => 'Site surveys, route planning and network layout.',
            'Network Maintenance' => 'Scheduled checks, troubleshooting, upgrades and repairs.',
        ]],
        ['name'=>'MikroTik, Ubiquiti & hotspots', 'image'=>'network', 'alt'=>'Illustration of a wireless mast, a router and a phone on a hotspot', 'intro'=>'Router configuration, wireless equipment, hotspot rollout and billing.', 'items'=>[
            'MikroTik Configuration' => 'Router setup, PPPoE, hotspot, bandwidth management, firewall and VPN.',
            'Ubiquiti Devices' => 'Installation and configuration of access points and wireless links.',
            'Hotspot Deployment' => 'Site planning, equipment installation and login page setup.',
            'EazyRadius Billing System' => 'Billing for internet and hotspot services through our partner, EazyRadius.',
        ]],
        ['name'=>'Security systems', 'image'=>'security', 'alt'=>'Illustration of an electric fence, a CCTV camera and an access keypad', 'intro'=>'Protect homes, business premises and sites.', 'items'=>[
            'CCTV Installation' => 'Camera and recorder installation, remote viewing and maintenance.',
            'Access Control' => 'Card, fingerprint and keypad entry systems for doors and gates.',
            'Electric Fence' => 'Electric fence installation, energiser setup, alarms and repairs.',
        ]],
        ['name'=>'IT, cloud & cyber security', 'image'=>'it', 'alt'=>'Illustration of a cloud, servers, a security shield and a hard drive', 'intro'=>'Protect your data and keep your systems running.', 'items'=>[
            'Cyber Security' => 'Security assessments, firewall setup, malware removal and system hardening.',
            'Data Recovery' => 'Recovery of files from damaged, formatted or failing drives and memory devices.',
            'Cloud Computing' => 'Cloud setup, migration and management for files, email and applications.',
            'Data Backup & Disaster Recovery' => 'Backup planning and setup, so you can restore after a failure.',
            'Hosting & Servers' => 'Web hosting and server setup, deployment and maintenance.',
            'ICT Consultancy & Support' => 'Technical advice, system setup and IT support for organisations.',
        ]],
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
    $topics = [];
    foreach (service_groups() as $group) $topics[$group['name']] = array_keys($group['items']);
    return $topics + [
        'Internet plans' => array_column(packages(), 'name'),
        'Other' => ['Coverage check', 'Partnership', 'Something else'],
    ];
}
