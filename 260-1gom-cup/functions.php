<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (GOCU_SITE['load'] as $gocu_file) {
    require_once __DIR__ . '/inc/' . $gocu_file . '.php';
}
unset($gocu_file);
