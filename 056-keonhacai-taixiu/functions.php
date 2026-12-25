<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KNOU_SITE['load'] as $knou_file) {
    require_once __DIR__ . '/inc/' . $knou_file . '.php';
}
unset($knou_file);
