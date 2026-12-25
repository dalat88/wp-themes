<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SVPL_SITE['load'] as $svpl_file) {
    require_once __DIR__ . '/inc/' . $svpl_file . '.php';
}
unset($svpl_file);
