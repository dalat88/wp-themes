<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KZHN_SITE['load'] as $kzhn_file) {
    require_once __DIR__ . '/inc/' . $kzhn_file . '.php';
}
unset($kzhn_file);
