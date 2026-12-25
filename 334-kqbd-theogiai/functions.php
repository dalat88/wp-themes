<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KZTG_SITE['load'] as $kztg_file) {
    require_once __DIR__ . '/inc/' . $kztg_file . '.php';
}
unset($kztg_file);
