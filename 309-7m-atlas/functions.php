<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SVAT_SITE['load'] as $svat_file) {
    require_once __DIR__ . '/inc/' . $svat_file . '.php';
}
unset($svat_file);
