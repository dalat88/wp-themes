<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SVTS_SITE['load'] as $svts_file) {
    require_once __DIR__ . '/inc/' . $svts_file . '.php';
}
unset($svts_file);
