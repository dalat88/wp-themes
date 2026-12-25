<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (UTGD_SITE['load'] as $utgd_file) {
    require_once __DIR__ . '/inc/' . $utgd_file . '.php';
}
unset($utgd_file);
