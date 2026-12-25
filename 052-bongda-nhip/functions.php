<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (BZNH_SITE['load'] as $bznh_file) {
    require_once __DIR__ . '/inc/' . $bznh_file . '.php';
}
unset($bznh_file);
