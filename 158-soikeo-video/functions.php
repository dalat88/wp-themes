<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SKVD_SITE['load'] as $skvd_file) {
    require_once __DIR__ . '/inc/' . $skvd_file . '.php';
}
unset($skvd_file);
