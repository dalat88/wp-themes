<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KZHI_SITE['load'] as $kzhi_file) {
    require_once __DIR__ . '/inc/' . $kzhi_file . '.php';
}
unset($kzhi_file);
