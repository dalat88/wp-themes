<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SVBX_SITE['load'] as $svbx_file) {
    require_once __DIR__ . '/inc/' . $svbx_file . '.php';
}
unset($svbx_file);
