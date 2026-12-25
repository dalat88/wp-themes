<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (GOSC_SITE['load'] as $gosc_file) {
    require_once __DIR__ . '/inc/' . $gosc_file . '.php';
}
unset($gosc_file);
