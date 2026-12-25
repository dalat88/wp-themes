<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (GOXS_SITE['load'] as $goxs_file) {
    require_once __DIR__ . '/inc/' . $goxs_file . '.php';
}
unset($goxs_file);
