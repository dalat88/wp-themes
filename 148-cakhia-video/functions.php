<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (CKVD_SITE['load'] as $ckvd_file) {
    require_once __DIR__ . '/inc/' . $ckvd_file . '.php';
}
unset($ckvd_file);
