<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SKGD_SITE['load'] as $skgd_file) {
    require_once __DIR__ . '/inc/' . $skgd_file . '.php';
}
unset($skgd_file);
