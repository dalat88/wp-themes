<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KBO_SITE['load'] as $kbo_file) {
    require_once __DIR__ . '/inc/' . $kbo_file . '.php';
}
unset($kbo_file);
