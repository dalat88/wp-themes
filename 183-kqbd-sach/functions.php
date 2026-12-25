<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KZSA_SITE['load'] as $kzsa_file) {
    require_once __DIR__ . '/inc/' . $kzsa_file . '.php';
}
unset($kzsa_file);
