<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SVTD_SITE['load'] as $svtd_file) {
    require_once __DIR__ . '/inc/' . $svtd_file . '.php';
}
unset($svtd_file);
