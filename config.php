
<?php

// =====================================================
// ROOT FILESYSTEM PATH
// =====================================================

define('ROOT_PATH', __DIR__);

define('FILE_VERSISON', '0.0.9');

// Backward-compatible correctly spelled constant
if (!defined('FILE_VERSION')) {
    define('FILE_VERSION', FILE_VERSISON);
}


// =====================================================
// DYNAMIC BASE URL
// =====================================================

$protocol = (
    !empty($_SERVER['HTTPS']) &&
    $_SERVER['HTTPS'] !== 'off'
) ? 'https://' : 'http://';

$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

// Extract hostname without port
$hostname = strtolower(
    (string) parse_url('http://' . $host, PHP_URL_HOST)
);

// Default settings
$mode = 'local';
$base_folder = '';


// =====================================================
// DETECT LOCALHOST / PRIVATE LAN IP
// =====================================================

$isLocal = false;

// Localhost detection
if (in_array($hostname, ['localhost', '127.0.0.1'], true)) {

    $isLocal = true;

}

// Private IPv4 detection
elseif (
    filter_var($hostname, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) !== false &&
    filter_var(
        $hostname,
        FILTER_VALIDATE_IP,
        FILTER_FLAG_IPV4 |
        FILTER_FLAG_NO_PRIV_RANGE |
        FILTER_FLAG_NO_RES_RANGE
    ) === false
) {

    $isLocal = true;

}


// =====================================================
// LOCAL / LAN CONFIGURATION
// =====================================================

if ($isLocal) {

    define(
        'BASE_URL',
        $protocol . $host . '/core/devotion-group-csp'
    );

    $base_folder = '/global';

}


// =====================================================
// SHREE GURVE HOST CONFIGURATION
// =====================================================

elseif (str_starts_with($hostname, 'shreegurve')) {

    define(
        'BASE_URL',
        $protocol . $host . '/dgcps'
    );

}


// =====================================================
// LIVE CONFIGURATION
// =====================================================

else {

    define(
        'BASE_URL',
        $protocol . $host
    );

    $mode = 'live';

}


// =====================================================
// GLOBAL CONSTANTS
// =====================================================

define('MODE', $mode);

define('BASE_FOLDER', $base_folder);


// =====================================================
// COMMON FILESYSTEM PATHS
// =====================================================

define('ELEMENTS_PATH', ROOT_PATH . '/elements');

define('ASSETS_PATH', ROOT_PATH . '/assets');


// =====================================================
// DYNAMIC JURISDICTION LINKS
// =====================================================

function getJurisditionLink($jurisdiction = '')
{

    $jurisdictionArr = [

        'singapore' => (MODE == 'local')
            ? BASE_URL . '/singapore'
            : 'https://singapore.devotionglobalcsp.com',

        'hongkong' => (MODE == 'local')
            ? BASE_URL . '/hongkong'
            : 'https://hongkong.devotionglobalcsp.com',

        'mauritius' => (MODE == 'local')
            ? BASE_URL . '/mauritius'
            : 'https://mauritius.devotionglobalcsp.com',

        'india' => (MODE == 'local')
            ? BASE_URL . '/india'
            : 'https://india.devotionglobalcsp.com',

        'uae' => (MODE == 'local')
            ? BASE_URL . '/uae'
            : 'https://uae.devotionglobalcsp.com',

        'uk' => (MODE == 'local')
            ? BASE_URL . '/uk'
            : 'https://uk.devotionglobalcsp.com',

    ];

    return $jurisdictionArr[$jurisdiction] ?? BASE_URL;

}
