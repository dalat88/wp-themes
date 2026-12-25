<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KZCA_SITE['load'] as $kzca_file) {
    require_once __DIR__ . '/inc/' . $kzca_file . '.php';
}
unset($kzca_file);
