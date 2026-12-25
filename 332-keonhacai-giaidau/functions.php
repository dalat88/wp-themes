<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KNGD_SITE['load'] as $kngd_file) {
    require_once __DIR__ . '/inc/' . $kngd_file . '.php';
}
unset($kngd_file);
