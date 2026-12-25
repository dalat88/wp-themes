<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SKTS_SITE['load'] as $skts_file) {
    require_once __DIR__ . '/inc/' . $skts_file . '.php';
}
unset($skts_file);
