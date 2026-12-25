<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KZNG_SITE['load'] as $kzng_file) {
    require_once __DIR__ . '/inc/' . $kzng_file . '.php';
}
unset($kzng_file);
