<?php

declare(strict_types=1);

// DB connection settings, in priority order:
//   1. config/includes/db.local.php — shared hosting (cPanel / InfinityFree)
//      injects nothing, so the host's credentials live in that one
//      gitignored file. Create it ON THE HOST from db.local.example.php.
//   2. DB_HOST / DB_PORT / DB_NAME / DB_USER / DB_PASS env vars, read from
//      getenv(), then $_ENV / $_SERVER (Apache SetEnv lands in $_SERVER).
//   3. DATABASE_URL — a 12-factor host (EthioDeploy MySQL addon) injects the
//      whole connection string as an encrypted env var instead of the repo.
//   4. Local XAMPP defaults.
// Constants become define() because the values are only known at runtime.
$_dbLocalFile = __DIR__ . '/includes/db.local.php';
$_dbLocal = is_file($_dbLocalFile) ? require $_dbLocalFile : [];
if (! is_array($_dbLocal)) {
    $_dbLocal = [];
}

$_dbEnv = static function (string $name): string {
    $value = getenv($name);
    if (is_string($value) && $value !== '') {
        return $value;
    }
    $value = $_ENV[$name] ?? $_SERVER[$name] ?? '';
    return is_string($value) ? $value : '';
};

$_dbPick = static function ($localValue, string $envName) use ($_dbEnv): string {
    return (is_string($localValue) && $localValue !== '') ? $localValue : $_dbEnv($envName);
};

$_dbHost = $_dbPick($_dbLocal['host'] ?? null, 'DB_HOST');
$_dbPort = $_dbPick($_dbLocal['port'] ?? null, 'DB_PORT');
$_dbName = $_dbPick($_dbLocal['name'] ?? null, 'DB_NAME');
$_dbUser = $_dbPick($_dbLocal['user'] ?? null, 'DB_USER');
// The password may legitimately be empty (local XAMPP root), so an explicitly
// present local value wins even when it is the empty string.
$_dbPass = array_key_exists('pass', $_dbLocal)
    ? (string) $_dbLocal['pass']
    : $_dbEnv('DB_PASS');

if ($_dbHost !== '' && $_dbName !== '' && $_dbUser !== '') {
    define('DB_HOST', $_dbHost);
    define('DB_PORT', (ctype_digit($_dbPort) && (int) $_dbPort > 0) ? $_dbPort : '3306');
    define('DB_NAME', $_dbName);
    define('DB_USER', $_dbUser);
    define('DB_PASS', $_dbPass);
} else {
    $_dbUrl = $_dbEnv('DATABASE_URL');
    $_dbPart = $_dbUrl !== '' ? parse_url($_dbUrl) : null;

    if (is_array($_dbPart) && isset($_dbPart['host'], $_dbPart['path'])) {
        define('DB_HOST', (string) $_dbPart['host']);
        define('DB_PORT', isset($_dbPart['port']) ? (string) (int) $_dbPart['port'] : '3306');
        define('DB_NAME', ltrim((string) $_dbPart['path'], '/'));
        // User and password arrive percent-encoded inside the URL.
        define('DB_USER', isset($_dbPart['user']) ? rawurldecode((string) $_dbPart['user']) : '');
        define('DB_PASS', isset($_dbPart['pass']) ? rawurldecode((string) $_dbPart['pass']) : '');
    } else {
        define('DB_HOST', 'localhost');
        define('DB_PORT', '3306');
        define('DB_NAME', 'vedic_astrology_learn');
        define('DB_USER', 'root');
        define('DB_PASS', '');
    }
    unset($_dbUrl, $_dbPart);
}
unset($_dbLocalFile, $_dbLocal, $_dbEnv, $_dbPick, $_dbHost, $_dbPort, $_dbName, $_dbUser, $_dbPass);

const SITE_NAME    = 'वैदिक ज्योतिष सिकाइ';
const SITE_TAGLINE = 'Nepal-focused bilingual Jyotish learning platform';

const SESSION_NAME     = 'val_session';
const SESSION_LIFETIME = 7200;
const CSRF_TOKEN_NAME  = '_csrf';
const PASSWORD_MIN_LEN = 8;

date_default_timezone_set('Asia/Kathmandu');

define('ROOT_DIR', dirname(__DIR__));

function base_path(): string
{
    $script = str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')));
    $root   = str_replace('\\', '/', ROOT_DIR);

    // Strip only a genuine prefix — plain str_replace() would also remove a
    // root fragment sitting in the middle of an unrelated path.
    $rel = str_starts_with($script, $root) ? substr($script, strlen($root)) : '';
    $rel = trim($rel, '/');

    if ($rel === '') {
        return '';
    }

    return str_repeat('../', substr_count($rel, '/') + 1);
}

// CSS को cache-busting version: public/css/ का सबै .css फाइलको नयाँसँग filemtime
function css_version(): string
{
    static $version = null;

    if ($version === null) {
        $version = '0';
        foreach (glob(ROOT_DIR . '/public/css/*.css') ?: [] as $file) {
            $version = max($version, (string) @filemtime($file));
        }
    }

    return $version;
}

if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_set_cookie_params([
        // Browser-session cookie: the server decides when a session ends
        // (sliding SESSION_LIFETIME below). A fixed 7200 s cookie stamp
        // would cut actively-using visitors off at the 2 h mark anyway.
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']),
    ]);
    // Session-file GC must agree with the app timeout, otherwise idle
    // sessions vanish after PHP's default 24 minutes.
    ini_set('session.gc_maxlifetime', (string) SESSION_LIFETIME);
    session_start();
}

if (!isset($_SESSION['created_at'])) {
    $_SESSION['created_at']    = time();
    $_SESSION['last_activity'] = time();
} elseif (time() - (int) ($_SESSION['last_activity'] ?? $_SESSION['created_at']) > SESSION_LIFETIME) {
    // Sliding timeout: SESSION_LIFETIME counts from the LAST request,
    // not from when the session was created.
    session_unset();
    session_destroy();
    session_start();
    $_SESSION['created_at']    = time();
    $_SESSION['last_activity'] = time();
    $_SESSION['flash'] = ['type' => 'warning', 'message' => 'Session expired. Please sign in again.'];
} else {
    $_SESSION['last_activity'] = time();
}
