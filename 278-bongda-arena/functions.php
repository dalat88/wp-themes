<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (BZAR_SITE['load'] as $bzar_file) {
    require_once __DIR__ . '/inc/' . $bzar_file . '.php';
}
unset($bzar_file);
