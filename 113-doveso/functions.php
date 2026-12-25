<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (DVS_SITE['load'] as $dvs_file) {
    require_once __DIR__ . '/inc/' . $dvs_file . '.php';
}
unset($dvs_file);
