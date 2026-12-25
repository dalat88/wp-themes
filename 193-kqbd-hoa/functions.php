<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KZHO_SITE['load'] as $kzho_file) {
    require_once __DIR__ . '/inc/' . $kzho_file . '.php';
}
unset($kzho_file);
