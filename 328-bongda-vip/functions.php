<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (BZVI_SITE['load'] as $bzvi_file) {
    require_once __DIR__ . '/inc/' . $bzvi_file . '.php';
}
unset($bzvi_file);
