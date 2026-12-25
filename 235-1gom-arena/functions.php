<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (GOAR_SITE['load'] as $goar_file) {
    require_once __DIR__ . '/inc/' . $goar_file . '.php';
}
unset($goar_file);
