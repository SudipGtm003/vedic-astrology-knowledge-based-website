<?php

declare(strict_types=1);

const DB_HOST = 'localhost';
const DB_NAME = 'vedic_astrology_learn';
const DB_USER = 'root';
const DB_PASS = '';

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
