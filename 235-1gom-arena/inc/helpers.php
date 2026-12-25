<?php
defined('ABSPATH') || exit;

define('GOAR_VERSION', '1.0.0');
define('GOAR_DIR', dirname(__DIR__));

function goar_input(string $key, string $method = 'GET'): string
{
    $src = $method === 'POST' ? $_POST : $_GET;
    $v = $src[$key] ?? '';
    return is_scalar($v) ? (string) wp_unslash($v) : '';
}

function goar_store_dir(string $sub): string
{
    $dir = WP_CONTENT_DIR . '/cache/' . GOAR_STORE . '/' . $sub;
    if (!is_dir($dir) && wp_mkdir_p($dir)) {
        @file_put_contents($dir . '/index.html', '');
    }
    if (in_array($sub, array('search', 'scores'), true) && !is_file($dir . '/.htaccess')) {
        @file_put_contents($dir . '/.htaccess', "Require all denied\nDeny from all\n");
    }
    return $dir;
}

function goar_store_url(string $sub): string
{
    return content_url('cache/' . GOAR_STORE . '/' . $sub);
}
