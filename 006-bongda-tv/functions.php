<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (BDTV_SITE['load'] as $bdtv_file) {
    require_once __DIR__ . '/inc/' . $bdtv_file . '.php';
}
unset($bdtv_file);
